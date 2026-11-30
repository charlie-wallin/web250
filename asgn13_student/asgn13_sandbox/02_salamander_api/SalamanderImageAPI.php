<?php
// A service class: handles the external API, not SQL or HTML.
class SalamanderImageAPI
{
    private PhotoCache $cache;

    public function __construct(string $cacheDirectory)
    {
        $this->cache = new PhotoCache($cacheDirectory);
    }

    public function find_photo(string $scientificName): array
    {
        $scientificName = trim($scientificName);
        if ($scientificName === '') {
            return ['status' => 'not_found', 'photo' => null, 'source' => 'none'];
        }
        // A cache hit returns before the closure makes any HTTP request.
        return $this->cache->remember($scientificName, function () use ($scientificName): array {
            try {
                $data = JsonHttpClient::get(self::build_url($scientificName));
                $photo = self::select_photo($data, $scientificName);
                return ['status' => $photo === null ? 'not_found' : 'ok', 'photo' => $photo];
            } catch (Throwable $exception) {
                error_log('Salamander image lookup: ' . $exception->getMessage());
                return ['status' => 'unavailable', 'photo' => null];
            }
        });
    }

    // BEGIN A01
    public static function build_url(string $scientificName): string
    {
        // Encode the query values, not the whole URL. Request only a few observations.
        $parameters = [
            'taxon_name' => trim($scientificName),
            'photos' => 'true',
            'photo_license' => 'cc0,cc-by',
            'quality_grade' => 'research',
            'per_page' => 5,
        ];
        return 'https://api.inaturalist.org/v1/observations?' .
            http_build_query($parameters, '', '&', PHP_QUERY_RFC3986);
    }
    // END A01

    // BEGIN A02
    public static function select_photo(array $data, string $scientificName): ?array
    {
        foreach ($data['results'] ?? [] as $observation) {
            $name = $observation['taxon']['name'] ?? '';
            // Do not assume the first hit is the requested species.
            if (strcasecmp($name, trim($scientificName)) !== 0) {
                continue;
            }
            foreach ($observation['photos'] ?? [] as $photo) {
                $license = strtolower($photo['license_code'] ?? '');
                $credit = trim($photo['attribution'] ?? '');
                $id = filter_var($photo['id'] ?? null, FILTER_VALIDATE_INT);
                // The observation's license is not necessarily the photo's license.
                if (!in_array($license, ['cc0', 'cc-by'], true) || $credit === '' ||
                    !is_int($id) || $id <= 0) {
                    continue;
                }
                $url = self::medium_url($photo['url'] ?? '');
                if ($url === null) {
                    continue;
                }
                return [
                    'url' => $url,
                    'attribution' => $credit,
                    'license' => $license,
                    'source_url' => 'https://www.inaturalist.org/photos/' . $id,
                ];
            }
        }
        return null; // No suitable photo in this response; not a PHP error.
    }
    // END A02

    // Provided URL validator: accept only documented open-data HTTPS image URLs.
    private static function medium_url(string $url): ?string
    {
        if (!preg_match('~^https://inaturalist-open-data\.s3\.amazonaws\.com/photos/[0-9]+/(?:square|thumb|small|medium|large|original)\.(?:jpe?g|png|webp)(?:\?[^#]*)?$~i', $url)) {
            return null;
        }
        // Change only the size part, not the host, ID or file extension.
        return preg_replace('~/(?:square|thumb|small|medium|large|original)(?=\.)~', '/medium', $url, 1);
    }
}
