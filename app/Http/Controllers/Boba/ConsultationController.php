<?php

namespace App\Http\Controllers\Boba;

use App\Http\Controllers\Controller;
use App\Services\VkNotifierService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public const SERVICES = [
        'none' => [ 'name' => 'Выберите',
            'start_check' => true ],
        'one' => [ 'name' => 'Решение одной проблемы (онлайн-консультация до 60 минут)',
            'price' => 2950 ],
        'free' => [ 'name' => 'Бесплатный, одна проблема до 60 минут (видео созвона могу использовать как хочу, публиковать и всё такое)',
            'price' => 0 ],
//        'all' => [ 'name' => 'Решение всех текущих проблем (онлайн-консультация до 3 часов, до 2 созвонов )',
//            'price' => 99500 ],
    ];

    public function create(Request $request): View
    {
        $requestHost = $request->getHost();

        $host = match ($requestHost) {
            'xn--80aba5c.xn--p1ai' => 'боба.рф',
            'xn--80ahaef3df4ibx.xn--p1ai' => 'дядяСерёжа.рф',
            default => 'ДядяСергей.рф',
        };

        return view('boba.consultation', [
            'host' => $host,
            'services' => self::SERVICES,
        ]);
    }

    public function keepAlive(Request $request): JsonResponse
    {
        return response()->json([
            'token' => $request->session()->token(),
        ]);
    }

    public function store(Request $request, VkNotifierService $notifier)
    {
        if (is_string($request->input('phone'))) {
            $request->merge(['phone' => preg_replace('/[^+0-9]/u', '', $request->input('phone'))]);
        }

        $validator = Validator::make($request->all(), [
            'service' => ['required', Rule::notIn(['none']), Rule::in(array_keys(self::SERVICES))],
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'vk' => ['required', 'string', 'max:254'],
            'tel' => ['required', 'string', 'max:254'],
            'email' => ['nullable', 'string', 'max:254'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9]{10,15}$/'],
            'city' => ['required', 'string', 'max:120'],
            'age' => ['required', 'integer', 'min:18', 'max:120'],
            'problem' => ['required', 'string', 'min:10', 'max:1000'],
            'previous_help' => ['nullable', 'string', 'max:300'],
            'health_limitations' => ['nullable', 'string', 'max:200'],
            'medications' => ['nullable', 'string', 'max:300'],
            'relatives' => ['nullable', 'string', 'max:300'],
            'start_time' => ['required', 'string', 'max:300'],
            'source' => ['required', 'string', 'max:200'],
            'rules_confirm' => ['accepted'],
            'website' => ['nullable', 'max:0'],
        ], [
            'service.required' => 'Выберите вариант обращения.',
            'service.in' => 'Выберите вариант обращения из списка.',
            'service.not_in' => 'Выберите вариант обращения.',
            'last_name.required' => 'Укажите фамилию.',
            'first_name.required' => 'Укажите имя.',
            'vk.required' => 'Укажите страницу ВКонтакте.',
            'tel.required' => 'Укажите телефон для MAX.',
            'phone.required' => 'Укажите номер телефона.',
            'phone.regex' => 'Проверьте номер телефона.',
            'city.required' => 'Укажите город.',
            'age.required' => 'Укажите возраст.',
            'age.integer' => 'Укажите возраст числом.',
            'age.min' => 'Консультации проводятся только для лиц старше 18 лет.',
            'age.max' => 'Проверьте возраст.',
            'problem.required' => 'Опишите, с чем хотите поработать.',
            'problem.min' => 'Добавьте несколько слов о запросе.',
            'start_time.required' => 'Укажите, когда вам удобно начать консультации.',
            'source.required' => 'Укажите, откуда вы узнали о методе Макулова.',
            'rules_confirm.accepted' => 'Нужно подтвердить, что вы ознакомились с правилами и условиями.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        $message = $this->buildVkMessage($data);

        Log::info('boba - consultation request', [
            'service' => $data['service'],
            'phone' => $data['phone'],
        ]);

        try {
            $notifier->send($message);
//            $notifier->send($message, timeout: 8);



        } catch (\Throwable $exception) {
            Log::warning('Не удалось доставить заявку на консультацию боба.рф во ВКонтакте.', [
                'exception' => $exception::class,
            ]);

            return back()->withInput()->with('consultation_error', 'Не получилось отправить заявку. Попробуйте ещё раз позже.');
        }

        return redirect('/consultation')->with('consultation_sent', true);
    }

    private function buildVkMessage(array $data): string
    {
        $orEmpty = fn (?string $value): string => filled($value) ? trim($value) : 'не указано';

        return "Новая заявка на консультацию — ".$_SERVER['HTTP_HOST']."\n"
            .'Вариант обращения: '.self::SERVICES[$data['service']]['name']." // ".( self::SERVICES[$data['service']]['price'] ?? '-' )."\n"
            .'Фамилия: '.trim($data['last_name'])."\n"
            .'Имя: '.trim($data['first_name'])."\n"
            .'ВКонтакте: '.trim($data['vk'])."\n"
            .'Телефон для MAX: '.trim($data['tel'])."\n"
            .'Телефон: '.$data['phone']."\n"
            .'Email: '.$orEmpty($data['email'] ?? null)."\n"
            .'Город: '.trim($data['city'])."\n"
            .'Возраст: '.$data['age']."\n"
            ."С чем хочет поработать:\n".trim($data['problem'])."\n"
            .'К кому уже обращались: '.$orEmpty($data['previous_help'] ?? null)."\n"
            .'Ограничения по физическому здоровью: '.$orEmpty($data['health_limitations'] ?? null)."\n"
            .'Медикаменты: '.$orEmpty($data['medications'] ?? null)."\n"
            .'Родственники на учёте у психиатра, психотерапевта, нарколога: '.$orEmpty($data['relatives'] ?? null)."\n"
            .'Когда планирует начать консультации: '.trim($data['start_time'])."\n"
            .'Откуда узнал(а) о методе Макулова: '.trim($data['source'])."\n"
            .'С правилами и условиями ознакомлен(а) и согласен(на): да';
    }
}
