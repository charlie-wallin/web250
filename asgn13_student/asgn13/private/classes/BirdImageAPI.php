<?php
// A service class: handles the external API, not SQL or HTML.
class BirdImageAPI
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
                error_log('Bird image lookup: ' . $exception->getMessage());
                return ['status' => 'unavailable', 'photo' => null];
            }
        });
    }

    // BEGIN A01
    public static function build_url(string $scientificName): string
    {
        // TODO A01: Build an encoded URL from the scientific name.
        // This safe placeholder makes no network request.
        throw new LogicException('Complete A01 before requesting a photo.');
    }
    // END A01

    // BEGIN A02
    public static function select_photo(array $data, string $scientificName): ?array
    {
        // TODO A02: Find an exact species and appropriately licensed photo.
        return null;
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
