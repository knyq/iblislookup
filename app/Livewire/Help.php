<?php

namespace App\Livewire;

use App\Support\Meta;
use Livewire\Component;

class Help extends Component
{
    public function mount()
    {
        Meta::set('title', __('Help'))
            ->set('og:title', __('Help'))
            ->set('description', __('Get more out of Discord with :app! Snowflake Decoder, Guild List with Stats, Invite Info and more...', ['app' => config('app.name')]))
            ->set('og:description', __('Get more out of Discord with :app! Snowflake Decoder, Guild List with Stats, Invite Info and more...', ['app' => config('app.name')]))
            ->set('keywords', 'help, faq, frequently asked questions, questions, support, ' . getDefaultKeywords());
    }

    public function render()
    {
        return view('help');
    }
}
