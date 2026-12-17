<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="/hleb/favicon.svg">
    <title>Хлебничная.рф — выпечка с душой. Пекарня и франшиза</title>
    <meta name="description" content="Сытные и сладкие пироги, пицца и выпечка. Выберите любимое и соберите заказ.">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Хлебничная.рф">
    <meta property="og:locale" content="ru_RU">
    <meta property="og:title" content="Хлебничная.рф — пироги и свежая выпечка">
    <meta property="og:description" content="Сытные и сладкие пироги, пицца и выпечка. Выберите любимое и соберите заказ.">
    <meta property="og:url" content="https://xn--80ablnmob2dxa6f.xn--p1ai/">
    <meta property="og:image" content="https://xn--80ablnmob2dxa6f.xn--p1ai/hleb/images/social-home.jpg">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Логотип Хлебничной и каравай">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Хлебничная.рф — пироги и свежая выпечка">
    <meta name="twitter:description" content="Сытные и сладкие пироги, пицца и выпечка. Выберите любимое и соберите заказ.">
    <meta name="twitter:image" content="https://xn--80ablnmob2dxa6f.xn--p1ai/hleb/images/social-home.jpg">
    <link rel="stylesheet" href="/hleb/site.css?v={{ filemtime(public_path('hleb/site.css')) }}">
    <script src="/hleb/site.js?v={{ filemtime(public_path('hleb/site.js')) }}" defer></script>
</head>
<body>
<div class="topline">Пекарня для девушек <span>Москва · ежедневно 09:00–21:00</span></div>
<header class="header wrap">
    <a href="#home" class="brand" aria-label="Хлебничная.рф — на главную">
        <span class="hleb-logo" aria-hidden="true"><span class="hleb-logo-word"><b>ХЛ</b><strong>ЕБНИЧНАЯ</strong></span><small>Жарим как надо!</small></span>
    </a>
    <nav aria-label="Основная навигация"><a href="#menu">Наша выпечка</a><a href="#about">О пекарне</a><a href="#contacts">Контакты</a></nav>
    <button class="cart-toggle" data-cart-open>Корзина <span data-cart-count>0</span></button>
</header>
<main id="home">
    <section class="catalog wrap section" id="menu">
        <div class="section-heading"><div><h2>Выбирайте<br><em>по любви.</em></h2></div><p>Для семейного ужина, уютного чаепития<br>и повода, который можно придумать самим.</p></div>
        <div class="catalog-tools"><div class="filters" aria-label="Категории выпечки"><button class="active" data-category="all" aria-pressed="true">Вся выпечка</button>@foreach(collect($products)->pluck('category')->unique() as $category)<button data-category="{{ $category }}" aria-pressed="false">{{ $category }}</button>@endforeach</div><label class="search"><span class="sr-only">Поиск по каталогу</span><input id="product-search" type="search" placeholder="Найти любимое…"><span aria-hidden="true">⌕</span></label></div>
        <div class="products">
        @foreach($products as $product)
            <article class="product" data-category="{{ $product['category'] }}" data-name="{{ mb_strtolower($product['name']) }}" data-product="{{ $product['id'] }}">
                <div class="product-picture">
                    @if(!empty($product['image']))<img src="{{ $product['image'] }}?t={{ is_file(public_path(ltrim($product['image'], '/'))) ? filemtime(public_path(ltrim($product['image'], '/'))) : 0 }}" alt="{{ $product['name'] }}" loading="lazy">@elseif(is_file(public_path('hleb/images/'.$product['id'].'.webp')))<img src="/hleb/images/{{ $product['id'] }}.webp?t={{ filemtime(public_path('hleb/images/'.$product['id'].'.webp')) }}" alt="{{ $product['name'] }}" loading="lazy">@else<div class="photo-pending"><span>Хлебничная.рф</span><small>Фотография скоро появится</small></div>@endif
                    <span class="weight">{{ $product['weight'] }}</span>
                </div>
                <div class="product-info"><small>{{ $product['category'] }}</small><h3>{{ $product['name'] }}</h3><div class="product-bottom"><strong>от {{ number_format($product['price'], 0, ',', ' ') }} ₽</strong><div class="product-quantity" data-product-controls="{{ $product['id'] }}"><button type="button" data-decrease="{{ $product['id'] }}" aria-label="Уменьшить количество: {{ $product['name'] }}" hidden>−</button><span data-product-count aria-label="Количество в корзине" hidden>0</span><button type="button" data-add="{{ $product['id'] }}" aria-label="Добавить: {{ $product['name'] }}">+</button></div></div></div>
            </article>
        @endforeach
        </div>
        <p id="no-products" hidden>Такой выпечки не нашли. Попробуйте другое название или категорию.</p>
        <button class="outline more" id="show-more">Показать ещё выпечку ↓</button>
        <p class="catalog-note">Цены за указанный вес. Наличие, итоговую стоимость и условия получения подтвердит пекарня.</p>
    </section>
    <section class="about section" id="about"><div class="wrap about-grid"><figure class="about-visual"><img src="/hleb/images/apple.webp" alt="Пирог с яблоком из пекарни Хлебничная.рф" loading="lazy"><figcaption><span>Простые вещи.</span><em>Большая любовь.</em></figcaption></figure><div class="about-copy"><span class="eyebrow">02 / НАША ИСТОРИЯ</span><h2>Дело<br><em>в тепле.</em></h2><p>Есть вещи, которые делают день лучше. Аромат свежего хлеба. Первый кусочек любимого пирога. Разговор за чашкой чая.</p><p>С 2016 года «Хлебничная.рф» создаёт такие моменты. Готовим из натуральных продуктов и верим: самое вкусное получается, когда делаешь с душой.</p><div class="about-facts"><div><b>01</b><span>Натуральные<br>ингредиенты</span></div><div><b>02</b><span>Пекарня<br>полного цикла</span></div><div><b>03</b><span>Рядом<br>с вашим домом</span></div></div></div></div></section>
    <section class="wrap section delivery" id="delivery"><div><span class="eyebrow">03 / КАК ЗАКАЗАТЬ</span><h2>Три шага.<br><em>И вы за столом.</em></h2></div><ol><li><span>01</span><div><h3>Выберите любимое</h3><p>Добавьте пироги, выпечку и напитки в корзину.</p></div></li><li><span>02</span><div><h3>Оставьте заявку</h3><p>Укажите телефон, город и пожелания к заказу.</p></div></li><li><span>03</span><div><h3>Согласуйте детали</h3><p>Уточните в пекарне наличие, время, доставку или самовывоз и способ оплаты.</p></div></li></ol></section>
    <section class="wrap section faq"><div><span class="eyebrow">05 / ВОПРОСЫ И ОТВЕТЫ</span><h2>Есть<br><em>вопрос?</em></h2></div><div><details><summary>Как оформить заказ?</summary><p>Выберите выпечку, откройте корзину и оставьте контактные данные. Заявка не является оплатой: итоговую стоимость, наличие и время получения нужно согласовать с пекарней.</p></details><details><summary>Можно ли заказать выпечку на праздник?</summary><p>В каталоге есть большие пироги и банкетные пирожки. Укажите дату, количество гостей и пожелания в комментарии к заявке.</p></details><details><summary>Где узнать состав и аллергены?</summary><p>Перед заказом уточните состав по телефону 8-922-262-22-89. Если у вас есть пищевая аллергия, обязательно сообщите об этом при согласовании заказа.</p></details></div></section>
    <section class="contacts" id="contacts"><div class="wrap contact-inner"><div><span class="eyebrow">06 / ДО ВСТРЕЧИ В ПЕКАРНЕ</span><h2>Ваши люди.<br><em>Ваше место.</em></h2><p>Москва · Приём заказов 09:00–21:00</p></div><div><a class="big-phone" href="tel:89222622289">8-922-262-22-89</a><a class="text-link" href="https://yandex.ru" target="_blank" rel="noopener">Адреса пекарен ↗</a></div></div></section>
</main>
<div class="closing-word wrap" aria-hidden="true">Хлебничная.рф</div>
<footer class="
header
wrap">
    <span class="hleb-logo" aria-hidden="true"><div><span class="hleb-logo-word"><b>ХЛ</b><strong>ЕБНИЧНАЯ</strong></span></div><small>Жарим как надо!</small></span>
{{--    <a class="brand footer-brand" href="#home">Хлебничная.рф</a>--}}
    <span>© {{ date('Y') }} · С теплом к вам.</span><a href="/franchise">Франшиза</a><button class="text-link" data-privacy-open>Обработка персональных данных</button><a href="#home">Наверх ↑</a><a href="https://php-cat.com" target="_blank" rel="noopener noreferrer">Создание сайта и php-cat.com</a></footer>
<dialog id="cart-dialog" aria-labelledby="cart-title"><button class="dialog-close" data-close aria-label="Закрыть">×</button><span class="eyebrow">ВАШ ВКУСНЫЙ ПЛАН</span><h2 id="cart-title">Корзина</h2><div id="cart-items"></div><div id="cart-summary"><div class="cart-total">Предварительно <strong id="cart-total"></strong></div><p class="muted">Стоимость и получение согласуем перед подтверждением.</p><form data-request-form="order">@include('hleb.form', ['kind' => 'order'])<button class="button" type="submit">Оставить заявку на заказ ↗</button><p role="status" class="form-status"></p></form></div><div id="cart-empty"><p>Здесь пока тихо. Давайте добавим что-нибудь вкусное?</p><button class="button" data-close>Выбрать выпечку</button></div></dialog>

<dialog id="privacy-dialog" aria-labelledby="privacy-title"><button class="dialog-close" data-close aria-label="Закрыть">×</button><h2 id="privacy-title">Ваши данные</h2><p>В форме запрашиваются имя, телефон, город и пожелания. Они сохраняются для обработки вашей заявки на заказ или консультацию по франшизе. Не указывайте платёжные данные.</p><p>Нажимая кнопку отправки и отмечая согласие, вы разрешаете обработать указанные данные для ответа на заявку. Для вопросов о данных и отзыва согласия обратитесь по телефону 8-922-262-22-89.</p></dialog>
@include('hleb.dev-notice')
<div id="toast" role="status"></div>
<script type="application/json" id="catalog-data">{!! json_encode($products, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
</body></html>
