<!doctype html>
<html lang="ru">
<head>

    @php

        if( isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] == 'xn--80aba5c.xn--p1ai' ){ $host = 'боба.рф'; }
        else if( isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] == 'xn--80ahaef3df4ibx.xn--p1ai' ){ $host = 'дядяСерёжа.рф'; }
//        elseif( isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] = 'xn--c1abaeby0cg8jb.xn--p1ai' ){ $host = '{{ $host }}'; }
        else{ $host = 'ДядяСергей.рф'; }

    @endphp

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $host }} — психосоматика Сергей Бакланов, Тюмень и онлайн</title>
    <meta name="description"
          content="Страх общения, выступлений или конкретных ситуаций, неуверенность и привычки, мешающие продуктивности? Обсудите с психосоматиком Сергеем Баклановым, подходит ли вам такой формат. Первая консультация бесплатная, без обязательств; стоимость дальнейшей работы обсуждается заранее.">
    <link rel="canonical" href="https://{{ $host }}/">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:site_name" content="{{ $host }}">
    <meta property="og:title" content="{{ $host }} — психосоматика Сергей Бакланов">
    <meta property="og:description"
          content="Работа со страхами и привычными реакциями, развитие уверенности и продуктивности. Бесплатно обсудим ваш запрос; формат и стоимость дальнейшей работы — заранее, без обязательств.">
    <meta property="og:url" content="https://{{ $host }}/">
    <meta property="og:image" content="https://{{ $host }}/boba/og-preview.jpg?v=7">
    <meta property="og:image:secure_url" content="https://{{ $host }}/boba/og-preview.jpg?v=7">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Сергей Бакланов, психосоматика и приглашение на бесплатную консультацию">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $host }} — психосоматика Сергей Бакланов">
    <meta name="twitter:description"
          content="Работа со страхами и привычными реакциями, развитие уверенности и продуктивности. Бесплатно обсудим ваш запрос; формат и стоимость дальнейшей работы — заранее, без обязательств.">
    <meta name="twitter:image" content="https://{{ $host }}/boba/og-preview.jpg?v=7">
    <meta name="theme-color" content="#111a1a">
    <link rel="icon" href="/boba/favicon.ico" sizes="32x32">
    <link rel="icon" href="/boba/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/boba/apple-touch-icon.png">
    <link rel="stylesheet" href="/boba/site.css">

    <link rel="stylesheet" href="/css/output.css?v={{ filemtime(public_path('css/output.css')) }}" />
    <script>window.dataLayer = window.dataLayer || [];</script>
    <script src="/boba/site.js" defer></script>

</head>

<body>

<x-boba.header host="{{ $host }}" zapis="da" />

@if(1==2)
<header class="topbar wrap">
    <a class="brand" href="#top" aria-label="{{ $host }} — психосоматика Сергей Бакланов"><span
            class="brand-oval">{{ $host }}</span>
{{--        <span class="brand-copy"><strong>Сергей Бакланов</strong><small>психосоматика</small></span>--}}
    </a>
    <nav aria-label="Основная навигация"><a href="#services">Направления</a><a href="#approach">Как проходит
            работа</a></nav>
    <a class="button button-small" href="/consultation" data-consult="Бесплатная консультация">Записаться <span>↗</span></a>
</header>
@endif



<main id="top">

    @if(session('boba_sent'))
        <div class="notice success" role="status">Спасибо! Заявка отправлена. Я свяжусь с вами по указанному номеру.
        </div>
    @elseif(session('boba_error'))
        <div class="notice error" role="alert">{{ session('boba_error') }}</div>
    @endif

    <section class="service-promo wrap" aria-label="Направления работы" aria-roledescription="карусель"
             data-promo-carousel>
        <div class="promo-viewport ">
            @foreach(\App\Models\BobaAd::where('is_active', true)->orderBy('sort_order')->get() as $index => $ad)
            <article class="promo-slide {{ $index === 0 ? 'is-active' : '' }}" data-promo-slide aria-hidden="{{ $index === 0 ? 'false' : 'true' }}">
                <div class="promo-copy">

                    <div class="promo-details">
                        <h2>{{ $ad->ad_name }}</h2>
                        <p>{{ $ad->ad_description }}</p>
                        @if($ad->ad_show_link)
                        <a class="button promo-cta" href="/consultation" data-consult="{{ $ad->ad_name }}">Записаться
                            <span>↗</span></a>
                        @endif
                    </div>
                </div>
                @if($ad->ad_image_path)
                <div class="promo-photo" style="--promo-photo:url('{{ $ad->ad_image_path }}')"><img class="promo-image"
                                                                                                     src="{{ $ad->ad_image_path }}"
                                                                                                     alt=""
                                                                                                     fetchpriority="high">
                </div>
                @endif
            </article>
            @endforeach
        </div>
        <div class="promo-controls" aria-label="Управление рекламными направлениями">
            <button class="promo-arrow" type="button" data-promo-prev aria-label="Предыдущее направление">←</button>
            <div class="promo-dots">
                @foreach(\App\Models\BobaAd::where('is_active', true)->orderBy('sort_order')->get() as $dotIndex => $dotAd)
                <button class="promo-dot {{ $dotIndex === 0 ? 'is-active' : '' }}" type="button" data-promo-to="{{ $dotIndex }}" aria-label="Показать направление {{ $dotIndex + 1 }}{{ $dotIndex === 0 ? '" aria-current="true"' : '' }}"></button>
                @endforeach
            </div>
            <button class="promo-arrow" type="button" data-promo-next aria-label="Следующее направление">→</button>
            <button class="promo-toggle" type="button" data-promo-toggle aria-label="Остановить смену направлений"
                    aria-pressed="false">Ⅱ
            </button>
        </div>
    </section>

    <section class="hero wrap">
        <div class="hero-copy">
            <p class="eyebrow"><span class="eyebrow-line"></span> ИНДИВИДУАЛЬНАЯ РАБОТА · ОНЛАЙН И ОЧНО</p>
            <h1><em>Меняться</em><br>можно
                {{--                <em>бережно.</em>--}}
            </h1>
            <p class="hero-lead">Если страх перед общением, выступлением или конкретной ситуацией ограничивает вас,
                обсудим, может ли психосоматическая работа помочь изменить привычную реакцию. Также можно работать над
                уверенностью и более продуктивными способами действовать.</p>
            <div class="hero-actions">
                <a class="button" href="/consultation" data-consult="Бесплатная консультация">Бесплатная консультация
                    <span>↗</span></a>
                <a class="under-link" href="#services">Посмотреть направления <span>↓</span></a></div>
            <p class="hero-footnote">Бесплатная консультация — без обязательств. Формат и стоимость дальнейшей работы
                обсуждаем заранее; результат индивидуален.</p>
        </div>
        <figure class="hero-portrait">
            <img src="/boba/sergey-baklanov.jpg" alt="Сергей Бакланов — специалист по психосоматике"
                 fetchpriority="high">
        </figure>
    </section>

    <div class="ticker" aria-hidden="true">
        <div class="ticker-track">
            <div class="ticker-group">
                <span>ЕСТЬ КОСЯК ?</span><b>✳</b><span>НАХОДИМ</span><b>✳</b><span>ОСОЗНАËТЕ ИЗМЕНЕНИЯ</span><b>✳</b><span>ПРИНИМАЕТЕ ИЗМЕНЕНИЯ</span><b>✳</b>
            </div>
            <div class="ticker-group">
                <span>ЕСТЬ КОСЯК ?</span><b>✳</b><span>НАХОДИМ</span><b>✳</b><span>ОСОЗНАËТЕ ИЗМЕНЕНИЯ</span><b>✳</b><span>ПРИНИМАЕТЕ ИЗМЕНЕНИЯ</span><b>✳</b>
            </div>
        </div>
    </div>

    <section class="section service-section" id="services">
        <div class="flex flex-col sm:flex-row">
            <div class="w-full sm:w-2/3 xl:w-1/2">
                <p class="text-[#64726d] text-lg xeyebrow">С ЧЕМ МОЖНО ОБРАТИТЬСЯ</p>
                <h2 class="text-[var(--primary)] text-[3rem]">Направления<br><em>работы</em></h2>
            </div>
            <p class="w-full sm:w-1/3 xl:w-1/2 text-[var(--muted)]
            xsection-intro">
                Можно обратиться со страхом конкретной ситуации, неуверенностью или привычками,
                которые мешают быть продуктивнее. На бесплатной консультации обсудим запрос и подходит ли вам такой
                формат работы.
            </p>
        </div>


        <div class="service-grid">
            <article class="service-card">
                <div class="service-copy"><h3>Ощущение нехватки энергии</h3>
                    <p>Довольно много внутренней энергии забирают мысли когда они нас от чего то защищают в голове (а это только там) а энергия уходит .... поправлю.</p>
                    <a class="card-link" href="/consultation" data-consult="Страхи и фобии">Бесплатная консультация <span>↗</span>
                    </a>
                </div>
            </article>
            <article class="service-card">
                <div class="service-copy"><h3>Страхи и фобии</h3>
                    <p>Общение, публичные выступления, поездки, темнота и другие ситуации, которые вызывают сильное
                        напряжение.</p>
                    <a class="card-link" href="/consultation" data-consult="Страхи и фобии">Бесплатная консультация <span>↗</span>
                    </a>
                </div>
            </article>
            <article class="service-card">
                <div class="service-copy"><h3>Тревога и стресс</h3>
                    <p>Внутреннее беспокойство, напряжение и трудности с расслаблением. Обсудим, что именно запускает
                        тревогу и мешает вам.</p>
                    <a class="card-link" href="/consultation" data-consult="Тревога и стресс">Бесплатная консультация
                        <span>↗</span></a>
                </div>
            </article>
            <article class="service-card">
                <div class="service-copy"><h3>Эмоции и напряжение</h3>
                    <p>Скованность, раздражение, злость и чувства, которым трудно найти выход. Работаем с тем, как они
                        проявляются в жизни.</p>
                    <a class="card-link" href="/consultation" data-consult="Эмоции и напряжение">Бесплатная консультация
                        <span>↗</span></a>
                </div>
            </article>
{{--            <article class="service-card">--}}
{{--                <div class="service-copy"><h3>Самооценка и личные стратегии</h3>--}}
{{--                    <p>Неуверенность, самокритика и привычные способы действовать, которые мешают в отношениях с собой--}}
{{--                        и окружающими.</p>--}}
{{--                    <a class="card-link" href="/consultation" data-consult="Самооценка и личные стратегии">Бесплатная--}}
{{--                        консультация <span>↗</span></a>--}}
{{--                </div>--}}
{{--            </article>--}}
{{--            <article class="service-card">--}}
{{--                <div class="service-copy"><h3>Потери и незавершённые истории</h3>--}}
{{--                    <p>Расставание, обида, воспоминания и повторяющиеся мысли, от которых сложно переключиться.</p>--}}
{{--                    <a class="card-link" href="/consultation" data-consult="Потери и незавершённые истории">Бесплатная--}}
{{--                        консультация <span>↗</span></a>--}}
{{--                </div>--}}
{{--            </article>--}}
{{--            <article class="service-card">--}}
{{--                <div class="service-copy"><h3>Навязчивые мысли и действия</h3>--}}
{{--                    <p>Повторяющиеся мысли и действия, трудности речи, в том числе заикание. На консультации обсудим--}}
{{--                        подходящий формат помощи.</p>--}}
{{--                    <a class="card-link" href="/consultation" data-consult="Навязчивые мысли и действия">Бесплатная--}}
{{--                        консультация <span>↗</span></a>--}}
{{--                </div>--}}
{{--            </article>--}}
{{--            <article class="service-card">--}}
{{--                <div class="service-copy"><h3>Личный и бизнес-коучинг</h3>--}}
{{--                    <p>Цели, решения, уверенность и баланс между работой и личной жизнью. Найдём более продуктивные--}}
{{--                        способы действовать.</p>--}}
{{--                    <a class="card-link" href="/consultation" data-consult="Личный и бизнес-коучинг">Бесплатная--}}
{{--                        консультация <span>↗</span></a>--}}
{{--                </div>--}}
{{--            </article>--}}
        </div>

        <p class="mx-auto w-full md:w-[80%] text-[21px] py-[2rem] text-center
        m-[26px 0 0] text-[#77827b] line-height-[1.65]
        ">
            Работаю только с совершенно летними.
            <br/>
            Я не работаю с&nbsp;психическими расстройствами, зависимостями и&nbsp;семейной терапией.<br/>
            Работа с&nbsp;поправками в&nbsp;психосоматике не&nbsp;заменяет помощь врача или психотерапевта. Если вы уже&nbsp;наблюдаетесь
            у&nbsp;специалиста, сообщите
            об&nbsp;этом на&nbsp;консультации.</p>
    </section>

    <section class="work-values">
        <div class="wrap work-values-grid">
            <article class="work-value">
                <p class="eyebrow">ПОНЯТНЫЕ УСЛОВИЯ</p>
                <h2>Сначала обсудим формат и стоимость</h2>
                <p>Первая консультация бесплатная и ни к чему не обязывает. Если решите продолжить, каждая дальнейшая
                    работа оплачивается; формат и стоимость назову до начала работы. У меня нет медицинского
                    образования,
                    поэтому я не берусь за запросы, требующие диагностики или лечения заболеваний, и порекомендую
                    обратиться к врачу.</p>
            </article>
            <article class="work-value work-value-result">
                <p class="eyebrow">МОЯ ЦЕЛЬ — РЕЗУЛЬТАТ</p>
                <h2>Если работа даст результат — буду рад бонусу</h2>
                <p>Моя цель — чтобы вы на практике заметили изменения и стали в обычной жизни реагировать и вести себя
                    как хотите сами. Если по итогам вы сочтёте, что я хорошо выполнил работу и она помогла
                    вам, я планирую получить бонус за результат.</p>
                <div class="text-center mt-3">
                    <a
{{--                        href="https://www.tinkoff.ru/rm/baklanov.sergey34/i4J5b154" --}}
                        href="https://boosty.to/boba777"
                        target="_blank"

                       class="
{{--                                border border-1 border-gray-800 --}}
                                bg-gradient-to-tr from-yellow-200 to-yellow-300
                                underline
                                p-2 rounded ">Отправить бонус</a>
                </div>
            </article>
        </div>
    </section>

    <section class="approach" id="approach">
        <div class="wrap approach-inner">
            <div><p class="eyebrow">ПОНЯТНЫЙ ПЕРВЫЙ ШАГ</p>
                <h2>Как проходит<br><em>знакомство</em></h2>
                <p class="approach-copy">Бесплатная консультация нужна, чтобы спокойно описать ситуацию, задать вопросы
                    и понять, подойдёт ли вам такой формат работы.</p>
                <a class="button" href="/consultation" data-consult="Бесплатная консультация">Обсудить мой запрос
                    <span>↗</span></a>
            </div>
            <ol class="steps">
                <li><span>01</span>
                    <div><h3>Вы оставляете заявку</h3>
                        <p>Телефон и несколько слов о том, что вас беспокоит.</p></div>
                </li>
                <li><span>02</span>
                    <div><h3>Я связываюсь с вами</h3>
                        <p>Уточним удобное время и формат — онлайн или очно.</p></div>
                </li>
{{--                <li><span>03</span>--}}
{{--                    <div><h3>Обсуждаем ситуацию</h3>--}}
{{--                        <p>Вы задаёте вопросы, а мы определяем следующий шаг без обязательств.</p></div>--}}
{{--                </li>--}}
                <li><span>03</span>
                    <div><h3>Проводим созвон</h3>
                        <p>Поговорим, поправлю что нужно, проверим как сработало, заканчиваем созвон.</p></div>
                </li>
                <li><span>04</span>
                    <div><h3>Проверяете в реальности</h3>
                        <p>Проверяете в реальных обстановках есть ли изменения, пиишите мне отзыв о проведённой работе, отправляйте в вк, смс, макс.</p></div>
                </li>
            </ol>
        </div>
    </section>

</main>

<x-boba.footer host="{{ $host }}" />
<x-boba.counter />



</body>
</html>
