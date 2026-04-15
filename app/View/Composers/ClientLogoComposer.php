<?php

namespace App\View\Composers;

use App\Models\Api\MasterClient;
use Illuminate\View\View;

class ClientLogoComposer
{
    public function compose(View $view): void
    {
        try {
            $clientLogos = MasterClient::query()
                ->orderBy('sort_order')
                ->orderBy('company_name')
                ->get()
                ->map(fn ($client) => [
                    'name' => $client->company_name ?: $client->client_name,
                    'logo' => $client->logo,
                ])
                ->filter(fn ($client) => !empty($client['name']))
                ->values()
                ->all();
        } catch (\Throwable $e) {
            $clientLogos = [];
        }

        $view->with('clientLogos', $clientLogos);
    }
}
