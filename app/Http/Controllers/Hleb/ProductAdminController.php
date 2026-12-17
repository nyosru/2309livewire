<?php

namespace App\Http\Controllers\Hleb;

use App\Http\Controllers\Controller;
use App\Models\Hleb\Product;
use Illuminate\Http\Request;

class ProductAdminController extends Controller
{
    public function login(Request $request)
    {
        return view('hleb.admin-login', ['authenticated' => $request->session()->get('hleb_admin_authenticated') === true]);
    }

    public function authenticate(Request $request)
    {
        $request->validate(['password' => ['required', 'string', 'max:255']]);
        $secret = (string) config('hleb.admin_password');
        abort_if($secret === '', 503, 'Не настроен пароль панели.');
        if (! hash_equals($secret, (string) $request->input('password'))) {
            return back()->withErrors(['password' => 'Неверный пароль.']);
        }

        $request->session()->regenerate();
        $request->session()->put('hleb_admin_authenticated', true);

        return redirect('/admin/hleb');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('hleb_admin_authenticated');
        $request->session()->regenerateToken();

        return redirect('/admin/hleb/login');
    }

    public function index()
    {
        return view('hleb.admin-products', ['products' => Product::orderBy('category')->orderBy('name')->get()]);
    }

    public function update(Request $request, string $product)
    {
        $product = Product::findOrFail($product);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'weight' => ['required', 'string', 'max:40'],
            'price' => ['required', 'integer', 'min:0', 'max:10000000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        unset($data['photo']);
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('hleb/products', 'public');
            $data['image'] = '/storage/'.$path;
        }
        $product->update($data);

        return back()->with('status', 'Товар сохранён.');
    }

    public function destroy(string $product)
    {
        Product::findOrFail($product)->delete();

        return back()->with('status', 'Товар удалён из каталога.');
    }
}
