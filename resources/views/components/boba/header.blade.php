<header class="topbar wrap">

    <a class="brand" href="#top" aria-label="{{ $host }} — психосоматика Сергей Бакланов"><span
            class="brand-oval">{{ $host }}</span>
        {{--        <span class="brand-copy"><strong>Сергей Бакланов</strong><small>психосоматика</small></span>--}}
    </a>
    <nav aria-label="Основная навигация"><a href="/#services">Направления</a><a href="/#approach">Как проходит
            работа</a></nav>
    @if( !empty($zapis) )
        <a class="button button-small" href="/consultation" data-consult="Бесплатная консультация">Записаться
            <span>↗</span></a>
    @endif

</header>
