<?php

namespace App\Livewire\Boba;

use App\Models\BobaAd;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class BobaAdSettings extends Component
{
    use WithFileUploads;

    public $ad_name = '';
    public $ad_description = '';
    public $ad_image = '';
    public $adImagePublicPath = '';
    public $ad_link = '';
    public $ad_show_link = false;
    public $is_active = true;
    public $newImage;
    public $successMessage = '';

    public function mount()
    {
        $ad = BobaAd::first();
        if ($ad) {
            $this->ad_name = $ad->ad_name ?? '';
            $this->ad_description = $ad->ad_description ?? '';
            $this->ad_image = $ad->ad_image ?? '';
            $this->adImagePublicPath = $ad->ad_image ? asset($ad->ad_image) : '';
            $this->ad_link = $ad->ad_link ?? '';
            $this->ad_show_link = $ad->ad_show_link ?? false;
            $this->is_active = $ad->is_active ?? true;
        }
    }

    public function save()
    {
        $data = $this->validate([
            'ad_name' => ['nullable', 'string', 'max:200'],
            'ad_description' => ['nullable', 'string', 'max:2000'],
            'ad_image' => ['nullable', 'string'],
            'ad_link' => ['nullable', 'url', 'max:500'],
            'ad_show_link' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        if ($this->newImage) {
            $path = $this->newImage->store('boba/ads', 'public');
            if ($this->ad_image) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $this->ad_image));
            }
            $this->ad_image = 'storage/' . $path;
            $this->adImagePublicPath = asset($this->ad_image);
        }

        $ad = BobaAd::firstOrCreate([], [
            'ad_name' => $data['ad_name'],
            'ad_description' => $data['ad_description'],
            'ad_image' => $data['ad_image'],
            'ad_link' => $data['ad_link'],
            'ad_show_link' => $data['ad_show_link'],
            'is_active' => $data['is_active'],
        ]);

        $ad->update($data);
        $this->adImagePublicPath = $ad->ad_image ? asset($ad->ad_image) : '';

        $this->successMessage = 'Настройки сохранены.';
        $this->dispatch('flash-message');
    }

    public function deleteImage()
    {
        if ($this->ad_image) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $this->ad_image));
        }
        $this->ad_image = '';
        $this->adImagePublicPath = '';

        $ad = BobaAd::first();
        if ($ad) {
            $ad->update(['ad_image' => null]);
        }
    }

    public function render()
    {
        return view('livewire.boba.boba-ad-settings');
    }
}
