<?php

namespace App\Http\Controllers\Boba;

use App\Models\BobaAd;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BobaAdController
{
    public function index(): View
    {
        $ads = BobaAd::orderBy('sort_order')->get();

        return view('boba.admin.index', [
            'ads' => $ads,
        ]);
    }

    public function create(): View
    {
        return view('boba.admin.form', [
            'ad' => new BobaAd,
        ]);
    }

    public function store(): RedirectResponse
    {
        $data = $this->validated(request());
        $data['ad_show_link'] = request()->boolean('ad_show_link');
        $data['is_active'] = request()->boolean('is_active');
        $ad = BobaAd::create($data);
        $this->handleImageUpload(request(), $ad);

        return redirect()->away('/admin')->with('success', 'Рекламный блок добавлен.');
    }

    public function edit(BobaAd $ad): View
    {
        return view('boba.admin.form', compact('ad'));
    }

    public function update(BobaAd $ad): RedirectResponse
    {
        $data = $this->validated(request());
        $data['ad_show_link'] = request()->boolean('ad_show_link');
        $data['is_active'] = request()->boolean('is_active');
        $ad->update($data);
        $this->handleImageUpload(request(), $ad);

        return back()->with('success', 'Изменения сохранены.');
    }

    public function toggleVisibility(BobaAd $ad): RedirectResponse
    {
        $ad->update(['is_active' => !$ad->is_active]);

        return back()->with('success', $ad->is_active ? 'Блок включён.' : 'Блок выключен.');
    }

    public function destroy(BobaAd $ad): RedirectResponse
    {
        if ($ad->ad_image_path) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $ad->ad_image_path));
        }
        $ad->delete();

        return redirect()->away('/admin')->with('success', 'Рекламный блок удалён.');
    }

    private function validated($request): array
    {
        return $request->validate([
            'ad_name' => ['nullable', 'string', 'max:200'],
            'ad_description' => ['nullable', 'string', 'max:2000'],
            'ad_image_path' => ['nullable', 'string', 'max:255'],
            'new_image' => ['nullable', 'image', 'max:6144'],
            'ad_link' => ['nullable', 'url', 'max:500'],
            'ad_show_link' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function handleImageUpload($request, $ad): void
    {
        if ($request->file('new_image')) {
            if ($ad->ad_image_path) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $ad->ad_image_path));
            }
            $path = $request->file('new_image')->store('boba/ads', 'public');
            $ad->update(['ad_image_path' => 'storage/' . $path]);
        }
    }
}
