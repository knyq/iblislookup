<?php

namespace App\Livewire;

use App\Support\Meta;
use Livewire\Component;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class Domains extends Component
{
    public $domain;
    public $isBadDomain = false;
    public $isOfficialDomain = false;

    /**
     * Discord's bad domain hashes, kept server-side only (thousands of entries:
     * storing them in a public property would ship them with every request).
     */
    protected function badDomainHashes(): array
    {
        return Cache::flexible('bad-domains', [900, 3600], function () {
            $response = Http::discord()->get(config('discord.cdn_url') . '/bad-domains/hashes.json');

            return $response->ok() ? array_flip($response->json() ?? []) : [];
        });
    }

    public function checkDomain()
    {
        $this->isOfficialDomain = false;
        if (filter_var($this->domain, FILTER_VALIDATE_URL)) {
            $this->domain = parse_url($this->domain, PHP_URL_HOST);
        }

        $domain = strtolower(trim((string) $this->domain));
        $this->isBadDomain = isset($this->badDomainHashes()[hash('sha256', $domain)]);

        foreach (getOfficialDiscordDomains() as $officialDomain) {
            $officialDomain = strtolower($officialDomain);
            if ($domain == $officialDomain || str_ends_with($domain, '.' . $officialDomain)) {
                $this->isOfficialDomain = true;
                return;
            }
        }
    }

    public function mount()
    {
        Meta::set('title', __('Bad Domain Check'))
            ->set('og:title', __('Bad Domain Check'))
            ->set('description', __('Check if a domain is listed as a bad domain on Discord.'))
            ->set('og:description', __('Check if a domain is listed as a bad domain on Discord.'))
            ->set('keywords', 'bad, bad domain, bad domains, ' . getDefaultKeywords());
    }

    public function render()
    {
        return view('domains');
    }
}
