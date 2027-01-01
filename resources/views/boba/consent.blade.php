<!doctype html>
<html lang="ru" prefix="og: https://ogp.me/ns#">
<head>

    @php

        if( isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] == 'xn--80aba5c.xn--p1ai' ){ $host = 'боба.рф'; }
        else if( isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] == 'xn--80ahaef3df4ibx.xn--p1ai' ){ $host = 'дядяСерёжа.рф'; }
//        elseif( isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] = 'xn--c1abaeby0cg8jb.xn--p1ai' ){ $host = '{{ $host }}'; }
        else{ $host = 'ДядяСергей.рф'; }

    @endphp


    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('boba.partials.meta', [
        'siteName' => $host,
        'pageTitle' => 'Текст согласия — ' . $host,
        'pageDescription' => 'Текст согласия на работу с Сергеем Баклановым — психосоматика онлайн и в Тюмени.',
        'ogTitle' => 'Текст согласия — ' . $host,
        'ogDescription' => 'Информация для клиентов: как оформить согласие на работу с Сергеем Баклановым.',
        'imageAlt' => 'ДядяСергей.рф — психосоматика Сергей Бакланов',
    ])
    <meta name="theme-color" content="#f5f6f1">
    <link rel="icon" href="/boba/favicon.ico" sizes="32x32">
    <link rel="icon" href="/boba/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/boba/apple-touch-icon.png">
    <link rel="stylesheet" href="/boba/site.css">
    <link rel="stylesheet" href="/css/output.css?v={{ filemtime(public_path('css/output.css')) }}" />
</head>
<body>

<x-boba.header host="{{ $host }}" zapis="da" />

<main class="consent-page wrap" id="top">
    <p class="eyebrow"><span class="eyebrow-line"></span> ИНФОРМАЦИЯ ДЛЯ КЛИЕНТОВ</p>
    <h1 class="text-[2.5rem]">Текст согласия</h1>

    <section class="consent-instructions" aria-labelledby="consent-instructions-title">
        <h2 id="consent-instructions-title">Как оформить согласие</h2>
        <p>1 - Перепишите этот текст от руки на листе ( укажите свои ФИО, поставьте подпись )
            <br/>
            2 - Покажите лист на видео,
            <br/>
            3 - Прочитайте текст вслух.</p>
    </section>

{{--    <aside class="consent-note">--}}
{{--        Ознакомление с этой страницей само по себе не означает согласие. Разрешение на публикацию видео и переписки,--}}
{{--        обработку персональных данных и сведений о здоровье следует получать отдельно, добровольно и с указанием--}}
{{--        конкретных целей и перечня данных.--}}
{{--    </aside>--}}

    <article class="consent-document">
        <p>Я, [фамилия, имя, отчество], находясь в здравом уме и твердой памяти, передаю Бакланову Сергею Сергеевичу
            все права на любое использование видеозаписей наших консультаций и копий переписок, в том числе на
            публикацию в сети Интернет.</p>

        <p>Осознаю, что всю ответственность за результат консультирования я несу самостоятельно и никаких претензий к
            Бакланову Сергею Сергеевичу не имею.</p>

        <p>Подтверждаю, что не состою на учете у психиатра и психических расстройств не имею.</p>

        <p>Разрешаю обрабатывать мои персональные данные, такие как фамилия, имя, отчество и род занятий. Разрешаю
            использовать мои изображение и голос.</p>

        <p>Обязуюсь на следующий день после консультации сообщить о результатах работы, даже если их не будет.</p>

        <p>Эта запись сделана мной, [фамилия, имя, отчество], [дата].</p>
    </article>

    <a class="consent-back" href="/">← На главную страницу</a>
</main>

<x-boba.footer :host="$host"/>
<x-boba.counter/>

</body>
</html>
