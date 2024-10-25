<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class CountryService
{
    public static function getCountries()
    {
        // Cache the country data for 24 hours (1440 minutes)
        return Cache::remember('countries', 1440, function () {
            $response = Http::get('https://restcountries.com/v3.1/all');
            if ($response->successful()) {
                return $response->json();
            }
            return [];
        });
    }
}