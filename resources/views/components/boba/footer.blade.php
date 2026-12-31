<footer class="
bg-[#131d1c]
py-5
{{--footer--}}
">
    <div class="w-full pb-5 flex flex-wrap flex-col md:flex-row align-middle
{{--    wrap footer-inner--}}
    ">
        <div class="
            w-full md:w-1/3  text-center
{{--        footer-col footer-left--}}
        " aria-label="Контакты">
            <a class="
{{--            brand footer-brand--}}
            " href="/" aria-label="{{ $host }} — психосоматика Сергей Бакланов">
                {{--                <span class="brand-oval">боба.рф</span>--}}
                <span class="brand-oval2">{{ $host }}</span>
                {{--                <span class="brand-copy"><strong>Сергей Бакланов</strong><small>психосоматика</small></span>--}}
            </a>

            {{--            <a class="footer-email" href="mailto:boba@php-cat.ru">boba@php-cat.ru</a>--}}

        </div>

        <div class="
        w-full md:w-1/3  text-center
{{--        footer-col footer-center--}}
        " aria-label="О специалисте">
            {{--            <p>Работа начинается с&nbsp;разговора.</p>--}}
            <small class="text-[#87948b]">© {{ date('Y') }}</small>
        </div>

        <div class="
        w-full md:w-1/3 text-center
{{--        footer-col footer-right--}}
        " aria-label="Полезные ссылки">
            <a class="underline text-[#87948b]" href="/contacts">Контакты</a>
            <a class="underline text-[#87948b]" href="/text-consent">Текст согласия</a>
        </div>
    </div>

    <div class="w-full flex flex-col md:flex-row flex-wrap text-center text-gray-400">
        <div class="w-full md:w-1/2">
            <a class="xcrm-link  text-sm" href="https://процессмастер.рф" target="_blank" rel="noopener noreferrer">CRM
                ПроцессМастер.рф ↗</a>
        </div>
        <div class="w-full md:w-1/2">
            <a class="xcreator-link  text-sm" target="_blank" href="https://php-cat.ru">Создание сайта — php-cat.ru</a>
        </div>
    </div>


</footer>
