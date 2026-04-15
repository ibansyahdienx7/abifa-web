<?php

namespace App\View\Composers;

use App\Models\Api\MasterClient;
use Illuminate\View\View;

class StatsAvatarComposer
{
    private const DEFAULT_LOGO = 'assets/img/logo.png';
    private const LIMIT = 4;

    public function compose(View $view): void
    {
        try {
            $clients = MasterClient::query()
                ->whereNotNull('logo')
                ->where('logo', '!=', '')
                ->inRandomOrder()
                ->limit(self::LIMIT)
                ->get();

            $avatars = $clients->map(fn ($client) => [
                'src' => $client->logo,
                'alt' => $client->company_name ?: $client->client_name ?: 'Client',
            ])->values()->all();

            // Pad with default logo if fewer than 4
            $defaultLogo = self::DEFAULT_LOGO;
            while (count($avatars) < self::LIMIT) {
                $avatars[] = [
                    'src' => $defaultLogo,
                    'alt' => config('app.brand', 'Abifa Teknik'),
                ];
            }
        } catch (\Throwable $e) {
            $avatars = array_fill(0, self::LIMIT, [
                'src' => self::DEFAULT_LOGO,
                'alt' => config('app.brand', 'Abifa Teknik'),
            ]);
        }

        $view->with('statsAvatars', $avatars);
    }
}
