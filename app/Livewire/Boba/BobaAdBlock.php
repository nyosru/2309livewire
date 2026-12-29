<?php

namespace App\Livewire\Boba;

use App\Models\BobaAd;
use Livewire\Component;

class BobaAdBlock extends Component
{
    public $data;

    public function mount()
    {
        $ad = BobaAd::where('is_active', true)
            ->whereNotNull('ad_name')
            ->where('ad_name', '!=', '')
            ->first();

        if ($ad) {
            $this->data = [
                'name' => $ad->ad_name,
                'description' => $ad->ad_description,
                'image' => $ad->ad_image ? asset($ad->ad_image) : null,
                'link' => $ad->ad_link,
                'showLink' => (bool) $ad->ad_show_link,
                'hasContent' => true,
            ];
        } else {
            $this->data = [
                'hasContent' => false,
            ];
        }
    }

    public function render()
    {
        return view('livewire.boba.boba-ad-block');
    }
}
