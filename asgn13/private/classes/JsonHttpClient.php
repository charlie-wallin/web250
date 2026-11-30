<?php
// Shared HTTP helper. No database, login information or API key is sent.
class JsonHttpClient
{
    public static function get(string $url): array
    {
        if (!function_exists('curl_init')) {
            throw new RuntimeException('PHP cURL extension is not enabled.');
        }
        // Our course app talks to exactly one HTTPS API endpoint.
        if (!str_starts_with($url, 'https://api.inaturalist.org/v1/observations?')) {
            throw new RuntimeException('Unexpected API endpoint.');
        }
        $ch = curl_init($url);
        if ($ch === false) {
            throw new RuntimeException('Could not initialize cURL.');
        }
        try {
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true, // Return the body; do not print it.
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_TIMEOUT => 6,           // Do not freeze the bird page indefinitely.
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_HTTPHEADER => ['Accept: application/json'],
                CURLOPT_USERAGENT => 'WEB250-Student-Bird-Image-Demo/1.0',
            ]);
            $body = curl_exec($ch);
            $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            if ($body === false) {
                throw new RuntimeException('Network error: ' . curl_error($ch));
            }
            if ($status !== 200) {
                throw new RuntimeException('API HTTP status ' . $status);
            }
        } finally {
            curl_close($ch);
        }
        // true means associative arrays instead of stdClass objects.
        $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($data) || !isset($data['results']) || !is_array($data['results'])) {
            throw new RuntimeException('API response did not contain a results array.');
        }
        return $data;
    }
}
