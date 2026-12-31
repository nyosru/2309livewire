<?php

use App\Http\Controllers\Boba\BobaAdController;
use App\Http\Controllers\Boba\ConsultationController;
use App\Http\Controllers\Boba\ContactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$boba = function () {


    Route::view('/', 'boba.index')->name('home');
    Route::view('/text-consent', 'boba.consent')->name('consent');
    Route::get('/contacts', fn () => view('boba.contacts'))->name('contacts');
    Route::post('/contacts', [ContactController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('contacts.store');
    Route::get('/consultation', [ConsultationController::class, 'create'])->name('consultation');
    Route::get('/consultation/keepalive', [ConsultationController::class, 'keepAlive'])->name('consultation.keepalive');
    Route::post('/consultation', [ConsultationController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('consultation.store');


    // Boba admin auth
    Route::get('/admin/login', function (Request $request) {
        if ($request->session()->get('boba_admin_authenticated') === true) {
            return redirect()->away('/admin');
        }

        return view('boba.admin.login');
    })->name('admin.login');

    Route::post('/admin/login', function (Request $request) {
        $request->validate(['password' => ['required', 'string']]);

        $configuredPassword = (string) config('services.boba.admin_password');

        if ($configuredPassword === '') {
            return back()->withErrors(['password' => 'Пароль администратора не настроен.'])->onlyInput();
        }

        if (! hash_equals($configuredPassword, (string) $request->input('password'))) {
            return back()->withErrors(['password' => 'Неверный пароль.'])->onlyInput();
        }

        $request->session()->regenerate();
        $request->session()->put('boba_admin_authenticated', true);

        $intended = $request->session()->pull('url.intended', '/admin');

        return redirect()->away($intended);
    })->middleware('throttle:5,1')->name('admin.login.submit');

    Route::middleware('boba.admin')->group(function () {

        Route::get('/admin', [BobaAdController::class, 'index'])->name('admin.index');
        Route::get('/admin/create', [BobaAdController::class, 'create'])->name('admin.create');
        Route::post('/admin', [BobaAdController::class, 'store'])->name('admin.store');

        Route::get('/admin/{ad}/edit', [BobaAdController::class, 'edit'])->name('admin.edit');
        Route::put('/admin/{ad}', [BobaAdController::class, 'update'])->name('admin.update');
        Route::patch('/admin/{ad}/toggle', [BobaAdController::class, 'toggleVisibility'])->name('admin.toggle');
        Route::delete('/admin/{ad}', [BobaAdController::class, 'destroy'])->name('admin.destroy');
        Route::post('/admin/logout', function (Request $request) {
            $request->session()->forget('boba_admin_authenticated');
            $request->session()->regenerateToken();

            return redirect()->away('/admin/login');
        })->name('admin.logout');

    });
};


$currentHost = request()->getHost();
$isLocalHost = in_array($currentHost, ['boba.local', 'localhost', '127.0.0.1'], true)
    || str_ends_with($currentHost, '.local');

$mainDomain = $isLocalHost
    ? 'boba.local'
    : 'xn--80ahaef3df4ibx.xn--p1ai'; // дядясерёжа.рф

Route::domain($mainDomain)->name('boba.')->group($boba);
//    'дядясергей.рф', '',
Route::domain('xn--c1abaeby0cg8jb.xn--p1ai')->name('boba0.')->group($boba);

$aliasDomains = [
    'боба.рф', 'xn--80aba5c.xn--p1ai',
//    'дядясергей.рф', 'xn--c1abaeby0cg8jb.xn--p1ai',
    'дядясережа.рф', 'xn--80ahaeag2eg8jb.xn--p1ai',
];

foreach ($aliasDomains as $aliasDomain) {
    Route::domain($aliasDomain)->get('{any?}', function (Request $request) use ($mainDomain) {
        return redirect()->away('https://' . $mainDomain . $request->getRequestUri(), 301);
    })->where('any', '.*');
}
