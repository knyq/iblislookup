<?php

namespace App\Livewire;

use App\Support\Meta;
use Livewire\Component;

class Home extends Component
{
    public function mount()
    {
        Meta::set('description', __('Get more out of Discord with :app! Snowflake Decoder, Guild List with Stats, Invite Info and more...', ['app' => config('app.name')]))
            ->set('og:description', __('Get more out of Discord with :app! Snowflake Decoder, Guild List with Stats, Invite Info and more...', ['app' => config('app.name')]))
            ->set('keywords', getDefaultKeywords());
    }

    public function render()
    {
        return view('home');
    }
}
