<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CurrencyService
{
    public function convertHufToEur($huf)
    {
        try {
            $rate = Cache::remember('eur_huf_rate', 3600, function () {
                $response = Http::withoutVerifying()->get('https://api.exchangerate-api.com/v4/latest/HUF');

                if ($response->successful()) {
                    return $response->json()['rates']['EUR'];
                }

                return 0;
            });

            if ($rate > 0) {
                return round($huf * $rate, 2);
            }

        } catch (\Exception $e) {
            Log::error('Currency conversion failed: ' . $e->getMessage());
        }

        return 0;
    }
}
