@php
    $metaSiteName = $siteName ?? 'ДядяСергей.рф';
    $metaTitle = $pageTitle;
    $metaDescription = $pageDescription;
    $metaOgTitle = $ogTitle ?? $pageTitle;
    $metaOgDescription = $ogDescription ?? $pageDescription;
    $metaUrl = url()->current();
    if (request()->getPathInfo() === '/') {
        $metaUrl .= '/';
    }
    $metaImagePath = $imagePath ?? '/boba/og-preview-4.jpg';
    $metaImageUrl = preg_match('~^https?://~i', $metaImagePath)
        ? $metaImagePath
        : url($metaImagePath);
    $metaImageUrl .= (str_contains($metaImageUrl, '?') ? '&' : '?') . 'v=' . ($imageVersion ?? '11');
    $metaImageAlt = $imageAlt ?? 'Сергей Бакланов — психосоматика: страхи, тревога, уверенность; консультации по созвону в ВК и Zoom';
@endphp
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<link rel="canonical" href="{{ $metaUrl }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="ru_RU">
<meta property="og:site_name" content="{{ $metaSiteName }}">
<meta property="og:title" content="{{ $metaOgTitle }}">
<meta property="og:description" content="{{ $metaOgDescription }}">
<meta property="og:url" content="{{ $metaUrl }}">
<meta property="og:image" content="{{ $metaImageUrl }}">
<meta property="og:image:secure_url" content="{{ $metaImageUrl }}">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $metaImageAlt }}">
<meta property="vk:image" content="{{ $metaImageUrl }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $metaOgTitle }}">
<meta name="twitter:description" content="{{ $metaOgDescription }}">
<meta name="twitter:image" content="{{ $metaImageUrl }}">
<meta name="twitter:image:alt" content="{{ $metaImageAlt }}">
