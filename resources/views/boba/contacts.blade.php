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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('boba.partials.meta', [
        'siteName' => $host,
        'pageTitle' => 'Контакты — ' . $host,
        'pageDescription' => 'Контакты Сергея Бакланова: телефон, MAX и форма сообщения.',
        'ogTitle' => 'Контакты — ' . $host,
        'ogDescription' => 'Свяжитесь с Сергеем Баклановым: телефон, MAX или форма на сайте.',
        'imageAlt' => 'Контакты Сергея Бакланова — психосоматика онлайн и в Тюмени',
    ])
    <meta name="theme-color" content="#f5f6f1">
    <link rel="icon" href="/boba/favicon.ico" sizes="32x32">
    <link rel="icon" href="/boba/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/boba/apple-touch-icon.png">
    <link rel="stylesheet" href="/boba/site.css">

    <link rel="stylesheet" href="/css/output.css?v={{ filemtime(public_path('css/output.css')) }}" />

</head>
<body>


<x-boba.header host="{{ $host }}" zapis="da"  />

<main class="contact-page wrap">
    <p class="eyebrow"><span class="eyebrow-line"></span> СВЯЗЬ СО МНОЙ</p>
    <h1>Контакты</h1>
    <div class="contact-profile">
        <img class="contact-portrait" src="/boba/sergey-baklanov.jpg" alt="Сергей Бакланов">
        <p class="contact-lead">Все вопросы пишите в МАКС либо отправляйте через форму на сайте.</p>
    </div>

    <div class="
    flex space-x-3
    contact-methods
    ">
{{--        <a class="contact-method" href="mailto:boba@php-cat.ru"><span>Электронная почта</span><strong>boba@php-cat.ru</strong></a>--}}
        <a class="w-1/2 contact-method" href="tel:+79324722289"><span>Телефон</span><strong>8-932-472-22-89</strong><small>Если не ответил, перезвоню</small></a>
        <a class="w-1/2 contact-method" href="https://max.ru/" target="_blank" rel="noopener noreferrer"><span>Мессенджер</span><strong>Написать в MAX ↗</strong><small>В MAX найдите меня по номеру телефона.</small></a>
    </div>

    <section class="contact-form-card" aria-labelledby="contact-form-title">
        <h2 id="contact-form-title">Отправить сообщение</h2>
        <p>Оставьте контакт для ответа и напишите, что хотели бы обсудить.</p>
        @if(session('contact_sent'))
            <div class="contact-status" role="status">Сообщение отправлено. Я свяжусь с вами по указанным контактам.</div>
        @elseif(session('contact_error'))
            <div class="contact-status contact-status-error" role="alert">{{ session('contact_error') }}</div>
        @endif
        <form method="post" action="{{ url('/contacts') }}" class="contact-form">
            @csrf
            <label>Ваше имя <span class="contact-optional">необязательно</span><input name="name" type="text" autocomplete="name" maxlength="120" value="{{ old('name') }}"></label>
            <div class="contact-inputs">
                <label>Телефон <span class="contact-optional">если нет email</span><input name="phone" type="tel" inputmode="tel" autocomplete="tel" maxlength="30" value="{{ old('phone') }}" placeholder="8-932-472-22-89"></label>
                <label>Электронная почта <span class="contact-optional">если нет телефона</span><input name="email" type="text" autocomplete="email" maxlength="254" value="{{ old('email') }}" placeholder="name@example.ru"></label>
            </div>
            <label>Сообщение<textarea name="message" rows="5" required minlength="10" maxlength="3000" placeholder="Напишите ваш вопрос или сообщение">{{ old('message') }}</textarea></label>
            <label class="check-row contact-consent"><input type="checkbox" name="consent" value="1" required @checked(old('consent'))><span>Согласен(на), чтобы мои контактные данные и сообщение были переданы в рабочий аккаунт ВКонтакте для ответа на обращение.</span></label>
            <label class="honeypot" aria-hidden="true">Сайт<input name="website" tabindex="-1" autocomplete="off"></label>
            @if($errors->any())
                <div class="form-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
            @endif
            <button class="button submit-button" type="submit">Отправить сообщение <span>↗</span></button>
            <small class="form-note">Контактные данные будут использованы, чтобы ответить на это сообщение.</small>
        </form>
    </section>
</main>

<x-boba.footer :host="$host" />
<x-boba.counter />

</body>
</html>
