<?php

namespace App\Livewire\Legal;

use App\Support\Meta;
use Livewire\Component;

class LegalNotice extends Component
{
    public function mount()
    {
        Meta::set('title', __('Legal Notice'))
            ->set('og:title', __('Legal Notice'))
            ->set('description', __('Legal Provider Identification of :app', ['app' => config('app.name')]))
            ->set('og:description', __('Legal Provider Identification of :app', ['app' => config('app.name')]))
            ->set('keywords', 'legal notice, ' . getDefaultKeywords())
            ->set('robots', 'noindex, nofollow');
    }

    public function render()
    {
        return view('legal.legal-notice');
    }
}
