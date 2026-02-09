<?php

namespace App\Service;

class OpenMeteoService
{
    private const GEOCODING_API_URL = 'https://geocoding-api.open-meteo.com/v1/search';
    private const WEATHER_API_URL = 'https://api.open-meteo.com/v1/forecast';

    public function __construct(
        private readonly string $apiBaseUrl = 'https://api.open-meteo.com/v1'
    ) {
    }

    /**
     * Geocode a location name to coordinates and location info.
     *
     * @return array{0: float, 1: float, 2: array{name: string, latitude: float, longitude: float, country: string|null, region: string|null}}
     * @throws \Exception
     */
    public function geocodeLocation(string $query): array
    {
        $url = sprintf(
            '%s?name=%s&count=1&language=en&format=json',
            self::GEOCODING_API_URL,
            urlencode($query)
        );

        $data = $this->makeRequest($url, 'Geocoding failed');

        if (empty($data['results'])) {
            throw new \Exception('Location not found: ' . $query);
        }

        $result = $data['results'][0];

        return [
            $result['latitude'],
            $result['longitude'],
            [
                'name' => $result['name'],
                'latitude' => $result['latitude'],
                'longitude' => $result['longitude'],
                'country' => $result['country'] ?? null,
                'region' => $result['admin1'] ?? null,
            ],
        ];
    }

    /**
     * Fetch weather data for given coordinates.
     *
     * @throws \Exception
     */
    public function fetchWeather(float $latitude, float $longitude): array
    {
        $url = sprintf(
            '%s/forecast?latitude=%f&longitude=%f&current=temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m,apparent_temperature',
            $this->apiBaseUrl,
            $latitude,
            $longitude
        );

        $data = $this->makeRequest($url, 'Unable to fetch weather');

        if (!isset($data['current'])) {
            throw new \Exception('Invalid response from Open-Meteo API');
        }

        return $data;
    }

    /**
     * Make an HTTP request using cURL.
     *
     * @throws \Exception
     */
    private function makeRequest(string $url, string $errorPrefix): array
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Open-Meteo-Client/1.0');

        $raw = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            throw new \Exception("HTTP {$httpCode} from Open-Meteo API");
        }

        $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);

        if (null === $data) {
            throw new \Exception($errorPrefix . ': Invalid JSON response');
        }

        return $data;
    }
}
