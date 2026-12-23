<?php

declare(strict_types=1);

namespace App\Config;

final class Goong
{
    public static function apiKey(): string
    {
        $key = getenv('GOONG_API_KEY') ?: getenv('AGRI_GOONG_API_KEY') ?: '';
        return trim((string) $key);
    }

    public static function geocodeAddress(string $address): ?array
    {
        $address = trim($address);
        $apiKey = self::apiKey();

        if ($address === '' || $apiKey === '') {
            return null;
        }

        $url = 'https://rsapi.goong.io/Geocode?address=' . rawurlencode($address)
            . '&api_key=' . rawurlencode($apiKey);
        $context = stream_context_create([
            'http' => [
                'timeout' => 6,
                'ignore_errors' => true,
                'header' => "Accept: application/json\r\nUser-Agent: AGRI-DRONE-360/1.0",
            ],
        ]);

        $response = @file_get_contents($url, false, $context);
        if ($response === false || $response === '') {
            return null;
        }

        $data = json_decode($response, true);
        $location = $data['results'][0]['geometry']['location'] ?? null;
        if (!is_array($location) || !isset($location['lat'], $location['lng'])) {
            return null;
        }

        return [
            'lat' => (float) $location['lat'],
            'lng' => (float) $location['lng'],
            'formatted_address' => (string) ($data['results'][0]['formatted_address'] ?? $address),
        ];
    }
}
