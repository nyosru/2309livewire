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
        'pageTitle' => 'Запись на консультацию — ' . $host,
        'pageDescription' => 'Запись на консультацию к Сергею Бакланову — психосоматика онлайн. Первая консультация бесплатная, без обязательств.',
        'ogTitle' => 'Запись на консультацию — ' . $host,
        'ogDescription' => 'Психосоматика онлайн и в Тюмени. Оставьте заявку: обсудим запрос, формат и стоимость дальнейшей работы заранее.',
        'imageAlt' => 'Запись на консультацию к Сергею Бакланову — психосоматика онлайн',
    ])
    <meta name="theme-color" content="#f5f6f1">
    <link rel="icon" href="/boba/favicon.ico" sizes="32x32">
    <link rel="icon" href="/boba/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/boba/apple-touch-icon.png">
    <link rel="stylesheet" href="/boba/site.css">
    <script src="/boba/site.js" defer></script>
    <script src="/boba/alpine.min.js" defer></script>
    <link rel="stylesheet" href="/css/output.css?v={{ filemtime(public_path('css/output.css')) }}" />
</head>
<body>

<x-boba.header host="{{ $host }}" zapis="0" />


<main class="consultation-page wrap">
    <p class="eyebrow"><span class="eyebrow-line"></span> ОНЛАЙН-КОНСУЛЬТАЦИЯ</p>
    {{--    <h1>Запись на&nbsp;консультацию</h1>--}}

    @if(session('consultation_sent'))
        <div class="contact-status
        bg-gradient-to-tr bg-from-green-600 to-yellow-400
        " role="status">Спасибо! Заявка отправлена. Я свяжусь с вами по указанным контактам.
        </div>
    @elseif(session('consultation_error'))
        <div class="contact-status contact-status-error" role="alert">{{ session('consultation_error') }}</div>
    @endif

    <form method="post" action="{{ url('/consultation') }}" class="consultation-form"
          data-form-keepalive="{{ url('/consultation/keepalive') }}"
          x-data="{ service: @js(old('service', 'none')), prices: @js(array_map(fn ($service) => $service['price'] ?? 0, $services)) }"
          x-init="$watch('service', (value) => {
              if ((prices[value] ?? 0) > 0) {
                  $nextTick(() => $refs.step1?.scrollIntoView({ behavior: 'smooth', block: 'start' }));
              }
          })">
        @csrf

        <section class="consult-step" aria-labelledby="consult-service-title">
            <h2 class="consult-step-title" id="consult-service-title">Вариант обращения</h2>

            <div class="consult-service-options">
                @foreach($services as $key => $label)
                    <label class="
{{--                    consult-service-option --}}
                        bg-gradient-to-tr from-green-100 to-blue-200
                        rounded-md p-4
                        w-full space-y-2">

                        <input type="radio" name="service" value="{{ $key }}"
                               x-model="service"
                               required @checked(old('service', 'none') === $key)>
                        <span>{{ $label['name'] }}
                            @if( isset($label['price']) )
                                <div
                                    style="text-align:right; font-weight: bold;">{{ $label['price'] == 0 ? 'Бесплатно' : number_format($label['price'], 0, ',', '`') . '₽' }}</div>
                            @endif
                        </span>

                    </label>
                @endforeach
            </div>
        </section>

        @if($errors->any())
            <div class="form-errors" role="alert">@foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach</div>
        @endif


        <template x-if="service !== 'none'">
            <div class="consult-details" data-consult-details>
            <section class="consult-step" aria-labelledby="consult-step-1" x-ref="step1">

                <p class="consult-step-number">Шаг 1</p>
                <div class="consult-grid">
                    <label><span>Имя <b class="text-red-800" >*</b></span>
                        <input name="first_name" type="text" autocomplete="given-name" required maxlength="100"
                               value="{{ old('first_name') }}">
                    </label>
                    <label><span>Фамилия <b class="text-red-800" >*</b></span>
                        <input name="last_name" type="text" autocomplete="family-name" required maxlength="100"
                               value="{{ old('last_name') }}">
                    </label>
                    <label class="consult-field-wide"><div>Страница в <A href="https://vk.com" class="text-blue-800 underline" target="_blank">Vk.ru</a> (можно там провести созвон)
                        <input name="vk" type="text" required maxlength="254"
                               value="{{ old('vk') }}" placeholder="vk.ru/phpcatcom">
                            </div>
                    </label>
                    <label class="consult-field-wide"><span>Телефон <b class="text-red-800" >*</b></span>
                        <input name="tel" type="text" required maxlength="254"
                               value="{{ old('tel') }}" placeholder="8-999-888-77-66">
                    </label>
{{--                    <label class="consult-field-wide">Email--}}
{{--                        <input name="email" type="email" autocomplete="email" required maxlength="254"--}}
{{--                               value="{{ old('email') }}" placeholder="name@example.ru">--}}
{{--                    </label>--}}
                </div>
            </section>

            <section class="consult-step" aria-labelledby="consult-step-2">
                <p class="consult-step-number">Шаг 2</p>
                <h2 class="consult-step-title" id="consult-step-2">Заполните информацию для&nbsp;принятия решения о&nbsp;проведении
                    диагностики:</h2>
                <div class="consult-grid">
{{--                    <label>Номер телефона--}}
{{--                        <input name="phone" type="tel" inputmode="tel" autocomplete="tel" required maxlength="22"--}}
{{--                               value="{{ old('phone') }}" placeholder="+7 (___) ___-__-__" pattern="[+0-9()\s-]{10,22}">--}}
{{--                    </label>--}}
{{--                    <label>Город--}}
{{--                        <input name="city" type="text" autocomplete="address-level2" required maxlength="120"--}}
{{--                               value="{{ old('city') }}">--}}
{{--                    </label>--}}
                    <label><span>Возраст <b class="text-red-800" >*</b></span>
                        <input name="age" type="number" inputmode="numeric" required min="18" max="120"
                               value="{{ old('age') }}">
                    </label>
                    <label class="consult-field-wide"><span>С&nbsp;чем конкретно хотите поработать? <b class="text-red-800" >*</b></span>
                        <textarea name="problem" rows="4" required minlength="10" maxlength="1000"
                                  placeholder="Например, заикание при общении со значимыми людьми">{{ old('problem') }}</textarea>
                    </label>
                    <label class="consult-field-wide">К&nbsp;кому уже обращались?
                        <textarea name="previous_help" rows="2" maxlength="300">{{ old('previous_help') }}</textarea>
                    </label>
                    <label class="consult-field-wide">
                        <span class="consult-field-heading">Ограничения</span>
                        <span class="consult-field-question">Есть ли ограничения по&nbsp;физическому здоровью?</span>
                        <textarea name="health_limitations" rows="2"
                                  maxlength="200">{{ old('health_limitations') }}</textarea>
                    </label>
                    <label class="consult-field-wide">
                        <span class="consult-field-heading">Медикаменты</span>
                        <span class="consult-field-question">Принимаете ли какие-либо медикаменты связанные с&nbsp;проблемой? Например, антидепрессанты.</span>
                        <textarea name="medications" rows="2" maxlength="300">{{ old('medications') }}</textarea>
                    </label>
                    <label class="consult-field-wide">
                        <span class="consult-field-heading">Родственники</span>
                        <span class="consult-field-question">Есть ли у&nbsp;вас среди прямых родственников лица состоящие на&nbsp;учете у&nbsp;психиатра, психотерапевта, нарколога? Если да, то кто?</span>
                        <textarea name="relatives" rows="2" maxlength="300">{{ old('relatives') }}</textarea>
                    </label>
                    <label class="consult-field-wide"><span>Когда планируете начать консультации? <b class="text-red-800" >*</b></span>
                        <span class="consult-field-hint">Дни недели, свободное время</span>
                        <textarea name="start_time" rows="2" required maxlength="300"
                                  placeholder="Дни недели, свободное время">{{ old('start_time') }}</textarea>
                    </label>
                    <label class="consult-field-wide">Откуда вы узнали о&nbsp;моём предложении?
                        <input name="source" type="text" required maxlength="200" value="{{ old('source') }}">
                    </label>
                </div>
            </section>

            <section class="consult-step" aria-labelledby="consult-step-3">
                <p class="consult-step-number">Шаг 3</p>
                <h2 class="consult-step-title" id="consult-step-3">Внимательно ознакомьтесь с&nbsp;правилами и&nbsp;условиями
                    проведения диагностики.</h2>

                <details class="consult-rules">
                    <summary>Правила</summary>
                    <div class="consult-rules-body">
                        <p>Записываясь на&nbsp;консультацию, Вы подтверждаете:</p>
                        <ul>
                            <li>Вы старше 18&nbsp;лет и&nbsp;не наблюдаетесь/наблюдались у&nbsp;психиатра</li>
                            <li>Если у&nbsp;Вас есть какие-либо острые либо хронические заболевания, Вы сообщите об&nbsp;этом
                                ДО&nbsp;начала консультации
                            </li>
                            <li>Если Вы регулярно принимаете (проходите курс лечения) какие-либо лекарственные препараты
                                Вы сообщите об&nbsp;этом ДО&nbsp;начала консультации
                            </li>
                            <li>Если Вы девушка и&nbsp;Вы беременны (послеродовой период), то&nbsp;сообщите об&nbsp;этом
                                ДО&nbsp;начала консультации
                            </li>
                            <li>Если Вы болеете простудным заболеванием (ОРЗ, ОРВИ, грипп и&nbsp;т.д.), то&nbsp;вы
                                сначала ПОЛНОСТЬЮ вылечитесь, а&nbsp;потом приедете на&nbsp;консультацию
                            </li>
                            <li>Авторская методика процесса проведения консультаций и&nbsp;диагностики является объектом
                                интеллектуальной собственности, поэтому без согласования со&nbsp;мной, запрещена любая
                                полная или частичная аудио-видео запись.
                            </li>
                        </ul>
                        <p>Бывает, что после работы у&nbsp;людей возникает желание отблагодарить меня за&nbsp;то&nbsp;что
                            они за&nbsp;одну консультацию решили проблему, которая мучила их долгие годы. Но&nbsp;это не&nbsp;обязательно
                            и&nbsp;по&nbsp;желанию.</p>
                        <p>В&nbsp;случае, если вы отмените консультацию или в&nbsp;ходе диагностики выяснится, что я не&nbsp;смогу
                            вам помочь, то&nbsp;из&nbsp;суммы возврата удерживается комиссия платёжной системы в&nbsp;размере
                            8% от&nbsp;суммы платежа. Денежные средства возвращаются на&nbsp;карту с&nbsp;которой была
                            произведена оплата в&nbsp;течение 10-ти рабочих дней в&nbsp;зависимости от&nbsp;банка,
                            выдавшего карту.</p>
                    </div>
                </details>

                <label class="check-row consult-confirm">
                    <input type="checkbox" name="rules_confirm" value="1" required @checked(old('rules_confirm'))>
                    <span>Отправляя заявку вы подтверждаете, что НЕ&nbsp;состоите на&nbsp;учете у&nbsp;психиатра, вы старше 18&nbsp;лет, деньги на&nbsp;проработку психосоматики вы заработали самостоятельно и&nbsp;они НЕ&nbsp;являются для вас последними (заёмными). Со&nbsp;всеми противопоказаниями к&nbsp;проработке психосоматики вы ознакомились самостоятельно. Все условия работы вам известны и&nbsp;принимаются безоговорочно.</span>
                </label>
            </section>

            <section class="consult-step" aria-labelledby="consult-step-4">
                <p class="consult-step-number">Шаг 4</p>
{{--                <h2 class="consult-step-title" id="consult-step-4">Для активации и&nbsp;отправки заявки на&nbsp;диагностику,--}}
{{--                    оплатите время работы Бакланова Сергея. После этого он свяжется с&nbsp;вами лично по&nbsp;МАКСу электронной--}}
{{--                    почте.</h2>--}}

{{--                <label class="honeypot" aria-hidden="true">Сайт<input name="website" tabindex="-1"--}}
{{--                                                                      autocomplete="off"></label>--}}

                <template x-if="(prices[service] ?? 0) > 0">
                    <div class="mb-4 rounded-xl border border-amber-300 bg-amber-50 p-4 text-lg leading-relaxed text-[#534b34]">
                        Сделайте перевод оплаты <strong x-text="prices[service]"></strong> руб. на карту 2204 3214 8022 6679 (в комментарии укажите свою фамилию)
                    </div>
                </template>

                <button class="button submit-button" type="submit">Отправить заявку <span>↗</span></button>
                <small class="form-note">Нажимая «Отправить», вы соглашаетесь на использование данных только для ответа
                    на&nbsp;эту заявку.</small>
            </section>
            </div>
        </template>
    </form>
</main>

<x-boba.footer :host="$host" />
<x-boba.counter />


</body>
</html>
