<?php

/*
|--------------------------------------------------------------------------
| Debug routes — domains inventory
|--------------------------------------------------------------------------
|
| Registers /debug/domains only when APP_DEBUG=true.
| When debug is off the route simply does not exist, so the page is
| available *only* if debug = true.
|
*/

if (config('app.debug')) {
    Route::get('/debug/domains', function () {
        $routeFiles = collect(glob(base_path('routes/*.php')))
            ->sort()
            ->values();

        $localHostPatterns = ['.local', '.lw', '.test', 'localhost', '127.0.0.1'];

        $isLocal = static function (string $host) use ($localHostPatterns): bool {
            foreach ($localHostPatterns as $pattern) {
                if (str_contains($host, $pattern)) {
                    return true;
                }
            }

            return false;
        };

        $labelForFile = static function (string $file): string {
            $name = basename($file, '.php');
            $name = preg_replace('/^web\./', '', $name);
            $name = preg_replace('/^api\./', 'api.', $name);

            return $name === 'web' ? 'web.php (misc)' : $name;
        };

        $extractQuoted = static function (string $text): array {
            preg_match_all("/'([^'\\n]+)'|\"([^\"\\n]+)\"/", $text, $m);
            $out = [];
            foreach ($m[1] as $i => $single) {
                $out[] = $single !== '' ? $single : $m[2][$i];
            }

            return array_values(array_filter($out, static fn ($v) => $v !== ''));
        };

        $looksLikeDomain = static function (string $value): bool {
            if ($value === '' || str_contains($value, '/') || str_contains($value, '\\')) {
                return false;
            }
            // ignore obvious non-domain strings
            if (in_array($value, ['local', 'production', 'testing', 'x', 'index', '127.0.0.1', 'localhost'], true)) {
                return false;
            }

            return (bool) preg_match('/^(xn--)?[\p{L}\p{N}*.-]+\.[\p{L}\p{N}-]+$/u', $value)
                || str_contains($value, '.local')
                || str_contains($value, '.lw')
                || str_contains($value, '.test');
        };

        $add = static function (array &$bucket, string $domain, string $env, string $file, string $note, bool $active) use (&$seen): void {
            $key = ($active ? 'a' : 'c') . '|' . $domain . '|' . $file;
            if (isset($seen[$key])) {
                return;
            }
            $seen[$key] = true;
            $bucket[] = [
                'value' => $domain,
                'env' => $env,
                'file' => $file,
                'note' => $note,
            ];
        };

        $categories = [];
        $commented = [];
        $seen = [];

        foreach ($routeFiles as $path) {
            $file = 'routes/' . basename($path);
            $label = $labelForFile($path);
            $lines = file($path) ?: [];
            $content = implode('', $lines);

            // Collect domains from variable arrays/assignments used as domain sources.
            $varDomains = [];
            if (preg_match_all('/\$(\w*[dD]omains?\w*)\s*=\s*(\[.*?\]);/s', $content, $vm)) {
                foreach ($vm[1] as $i => $varName) {
                    $strings = $extractQuoted($vm[2][$i]);
                    foreach ($strings as $s) {
                        if ($looksLikeDomain($s)) {
                            $varDomains[$varName][] = $s;
                        }
                    }
                }
            }
            // Scalar domain assignment: $domain = App::environment('local') ? 'a.local' : 'a.com';
            if (preg_match_all('/\$(domain\w*)\s*=\s*(.+?);/s', $content, $sm)) {
                foreach ($sm[1] as $i => $varName) {
                    $expr = $sm[2][$i];
                    $strings = array_values(array_filter($extractQuoted($expr), static fn ($v) => $looksLikeDomain($v)));
                    foreach ($strings as $sv) {
                        $varDomains[$varName][] = $sv;
                    }
                }
            }
            // Also foreach ([ 'a', 'b' ] as $domain) style lists
            if (preg_match_all('/foreach\s*\(\s*\[(.*?)\]\s+as\s+(?:\$[^=]+=>\s*)?\$domain/s', $content, $fm)) {
                foreach ($fm[1] as $block) {
                    foreach ($extractQuoted($block) as $s) {
                        if ($looksLikeDomain($s)) {
                            $varDomains['__foreach__'][] = $s;
                        }
                    }
                }
            }
            // foreach (['local' => 'marudi.local', 'production' => '...'] as $environment => $domain)
            if (preg_match_all('/foreach\s*\(\s*\[(.*?)\]\s+as\s+\$\w+\s*=>\s*\$domain/s', $content, $fm2)) {
                foreach ($fm2[1] as $block) {
                    if (preg_match_all("/'([^']+)'\s*=>\s*'([^']+)'|\"([^\"]+)\"\s*=>\s*\"([^\"]+)\"/", $block, $pairs)) {
                        foreach ($pairs[1] as $pi => $envKey) {
                            $k = $envKey !== '' ? $envKey : $pairs[3][$pi];
                            $v = $pairs[2][$pi] !== '' ? $pairs[2][$pi] : $pairs[4][$pi];
                            if ($looksLikeDomain($v)) {
                                $env = str_contains($k, 'local') ? 'local' : 'prod';
                                $varDomains['__foreach_map__'][] = ['value' => $v, 'env' => $env];
                            }
                        }
                    }
                }
            }

            $items = [];
            $fileCommented = [];

            $pendingDomainContext = '';

            foreach ($lines as $lineNo => $rawLine) {
                $line = rtrim($rawLine);
                $trimmed = ltrim($line);
                $isComment = str_starts_with($trimmed, '//');

                // Track multiline context for domain key
                if (str_contains($line, "'domain'") || str_contains($line, '"domain"') || str_contains($line, 'Route::domain(')) {
                    $pendingDomainContext = $line;
                } elseif ($pendingDomainContext !== '' ) {
                    $pendingDomainContext .= ' ' . $line;
                    // stop accumulating after we likely finished the expression
                    if (str_contains($line, ',') || str_contains($line, ');') || str_contains($line, '],')) {
                        // keep for this iteration below then reset after processing
                    }
                } else {
                    $pendingDomainContext = '';
                }

                $contextLine = $pendingDomainContext !== '' ? $pendingDomainContext : $line;

                $hasDomain = str_contains($contextLine, "'domain'") || str_contains($contextLine, '"domain"')
                    || str_contains($contextLine, 'Route::domain(');

                // local hosts list (ttt-style) - useful as domains even without domain key on same line
                $hasLocalHosts = preg_match('/\$localHosts\s*=\s*\[/', $contextLine) === 1;

                if (!$hasDomain && !$hasLocalHosts) {
                    // reset context if it got too long without domain resolution
                    if (strlen($pendingDomainContext) > 500) {
                        $pendingDomainContext = '';
                    }
                    continue;
                }

                // Resolve domain values
                $found = [];

                // Route::domain('literal') or Route::domain(<ternary>)
                if (preg_match_all("/Route::domain\(\s*'([^']+)'\s*\)|Route::domain\(\s*\"([^\"]+)\"\s*\)/", $contextLine, $dm)) {
                    foreach ($dm[1] as $i => $v) {
                        $val = $v !== '' ? $v : $dm[2][$i];
                        if ($val !== '' && $looksLikeDomain($val)) {
                            $found[] = ['value' => $val, 'env' => $isLocal($val) ? 'local' : 'prod', 'note' => 'Route::domain()'];
                        }
                    }
                }
                if (preg_match('/Route::domain\((.+?)\)\s*(?:->|;|\{)/', $contextLine, $dm2)) {
                    $expr = $dm2[1];
                    if (str_contains($expr, '?') && str_contains($expr, ':')) {
                        $domainStrings = array_values(array_filter($extractQuoted($expr), static fn ($s) => $looksLikeDomain($s)));
                        if (count($domainStrings) >= 2) {
                            $found[] = ['value' => $domainStrings[0], 'env' => $isLocal($domainStrings[0]) ? 'local' : 'prod', 'note' => 'Route::domain() по условию'];
                            $found[] = ['value' => $domainStrings[1], 'env' => $isLocal($domainStrings[1]) ? 'local' : 'prod', 'note' => 'Route::domain() по условию'];
                        }
                    }
                }

                // 'domain' => 'literal'
                if (preg_match("/['\"]domain['\"]\s*=>\s*'([^']+)'/", $contextLine, $m)) {
                    if ($looksLikeDomain($m[1])) {
                        $found[] = ['value' => $m[1], 'env' => $isLocal($m[1]) ? 'local' : 'prod', 'note' => ''];
                    }
                } elseif (preg_match('/["\']domain["\']\s*=>\s*"([^"]+)"/', $contextLine, $m)) {
                    if ($looksLikeDomain($m[1])) {
                        $found[] = ['value' => $m[1], 'env' => $isLocal($m[1]) ? 'local' : 'prod', 'note' => ''];
                    }
                }

                // ternary: 'domain' => ( ... ? 'a' : 'b')
                if (preg_match("/['\"]domain['\"]\s*=>\s*(.+)/s", $contextLine, $m)) {
                    $expr = $m[1];
                    if (str_contains($expr, '?') && str_contains($expr, ':')) {
                        // grab quoted strings in order of appearance in the expression
                        $strings = $extractQuoted($expr);
                        // Filter out env names/hosts used as condition values
                        $domainStrings = array_values(array_filter($strings, static function ($s) use ($looksLikeDomain) {
                            return $looksLikeDomain($s);
                        }));
                        // Special case: request()->getHost() === 'cfa.local' ? 'cfa.local' : 'cfa-center.ru'
                        // or in_array($requestHost, $localHosts, true) ? $requestHost : 'ttt72.ru'
                        if (count($domainStrings) >= 2) {
                            // heuristic: if condition compares to first literal, first is local, second prod
                            $found[] = ['value' => $domainStrings[0], 'env' => $isLocal($domainStrings[0]) ? 'local' : 'prod', 'note' => 'условие по окружению/хосту'];
                            $found[] = ['value' => $domainStrings[1], 'env' => $isLocal($domainStrings[1]) ? 'local' : 'prod', 'note' => 'условие по окружению/хосту'];
                        } elseif (count($domainStrings) === 1) {
                            // e.g. in_array(...) ? $requestHost : 'ttt72.ru'
                            $found[] = ['value' => $domainStrings[0], 'env' => $isLocal($domainStrings[0]) ? 'local' : 'prod', 'note' => 'условие по окружению/хосту'];
                            // also try to pull localHosts values
                            if (preg_match_all('/\$localHosts\s*=\s*\[(.*?)\]/s', $content, $lh)) {
                                foreach ($extractQuoted($lh[1][0] ?? '') as $lv) {
                                    if ($looksLikeDomain($lv)) {
                                        $found[] = ['value' => $lv, 'env' => 'local', 'note' => 'локальный хост из $localHosts'];
                                    }
                                }
                            }
                        }
                    } elseif (preg_match('/\$domain\b/', $expr)) {
                        // domain comes from variable; handled via varDomains below
                    }
                }

                // $localHosts = ['ttt.local', ...] line itself
                if ($hasLocalHosts && preg_match('/\$localHosts\s*=\s*\[(.*?)\]/', $contextLine, $lhm)) {
                    foreach ($extractQuoted($lhm[1]) as $lv) {
                        if ($looksLikeDomain($lv)) {
                            $found[] = ['value' => $lv, 'env' => 'local', 'note' => 'локальный хост из $localHosts'];
                        }
                    }
                }

                foreach ($found as $item) {
                    if ($isComment) {
                        $fileCommented[] = $item;
                    } else {
                        $items[] = $item;
                    }
                }

                // reset context once we've processed a domain-bearing chunk
                if ($hasDomain) {
                    $pendingDomainContext = '';
                }
            }

            // Variable-sourced domains (foreach $domain / Route::domain($domain))
            $usesDomainVar = (bool) preg_match("/['\"]domain['\"]\s*=>\s*\\\$domain\b|Route::domain\(\s*\\\$domain\s*\)/", $content);
            if ($usesDomainVar) {
                foreach (($varDomains['__foreach_map__'] ?? []) as $vd) {
                    $items[] = ['value' => $vd['value'], 'env' => $vd['env'], 'note' => 'из foreach по окружениям'];
                }
                foreach (($varDomains['__foreach__'] ?? []) as $vd) {
                    $items[] = ['value' => $vd, 'env' => $isLocal($vd) ? 'local' : 'prod', 'note' => 'из списка доменов'];
                }
                // named vars like $gerchikDomains
                foreach ($varDomains as $k => $vals) {
                    if (str_starts_with($k, '__')) {
                        continue;
                    }
                    foreach ($vals as $vd) {
                        $items[] = ['value' => $vd, 'env' => $isLocal($vd) ? 'local' : 'prod', 'note' => 'из $' . $k];
                    }
                }
            } else {
                // also include named var domains when Route::domain($domain) used with same var name pattern
                foreach ($varDomains as $k => $vals) {
                    if (str_starts_with($k, '__')) {
                        continue;
                    }
                    if (preg_match('/Route::domain\(\s*\$' . preg_quote($k, '/') . '\s*\)/', $content) || preg_match('/foreach\s*\(\s*\$' . preg_quote($k, '/') . '/', $content)) {
                        foreach ($vals as $vd) {
                            $items[] = ['value' => $vd, 'env' => $isLocal($vd) ? 'local' : 'prod', 'note' => 'из $' . $k];
                        }
                    }
                }
                foreach (($varDomains['__foreach_map__'] ?? []) as $vd) {
                    if (str_contains($content, 'as $environment => $domain') || str_contains($content, 'as $env => $domain')) {
                        $items[] = ['value' => $vd['value'], 'env' => $vd['env'], 'note' => 'из foreach по окружениям'];
                    }
                }
            }

            // De-dup within file
            $uniq = [];
            $finalItems = [];
            foreach ($items as $it) {
                $k = $it['value'] . '|' . $it['env'];
                if (isset($uniq[$k])) {
                    continue;
                }
                $uniq[$k] = true;
                $finalItems[] = $it + ['file' => $file];
            }

            $uniqC = [];
            $finalCommented = [];
            foreach ($fileCommented as $it) {
                $k = $it['value'] . '|' . $it['env'];
                if (isset($uniqC[$k])) {
                    continue;
                }
                $uniqC[$k] = true;
                $finalCommented[] = $it + ['file' => $file];
            }

            if ($finalItems) {
                $categories[$label] = [
                    'label' => $label . ' (' . $file . ')',
                    'items' => $finalItems,
                ];
            }

            foreach ($finalCommented as $it) {
                $commented[] = $it;
            }
        }

        // De-dup commented globally (skip ones that are already active)
        $activeKeys = [];
        foreach ($categories as $cat) {
            foreach ($cat['items'] as $it) {
                $activeKeys[$it['value'] . '|' . ($it['file'] ?? '')] = true;
            }
        }
        $seenC = [];
        $commented = array_values(array_filter($commented, function ($it) use (&$seenC, $activeKeys) {
            $k = $it['value'] . '|' . ($it['file'] ?? '');
            if (isset($seenC[$k]) || isset($activeKeys[$k])) {
                return false;
            }
            $seenC[$k] = true;

            return true;
        }));

        usort($commented, fn ($a, $b) => strcmp($a['value'], $b['value']) ?: strcmp($a['file'] ?? '', $b['file'] ?? ''));

        $config = [
            'app.debug' => config('app.debug'),
            'app.env' => config('app.env'),
            'app.url' => config('app.url'),
            'app.name' => config('app.name'),
        ];

        return view('debug.domains', compact('categories', 'config', 'commented'));
    })->name('debug.domains');
}
