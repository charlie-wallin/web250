<?php
// Provided infrastructure: cache small result arrays, not image files.
// All web requests for this installation share a lock and a one-second gate.
class PhotoCache
{
    public function __construct(private string $directory) {}

    public function remember(string $name, callable $load): array
    {
        $unavailable = ['status' => 'unavailable', 'photo' => null, 'source' => 'none'];
        if (!is_dir($this->directory) || !is_writable($this->directory)) {
            error_log('Photo cache directory is missing or not writable.');
            return $unavailable; // Do not repeatedly call an API if caching is broken.
        }
        // A hash keeps arbitrary database text out of file paths.
        $path = $this->directory . '/' . hash('sha256', strtolower(trim($name))) . '.json';
        $lock = @fopen($this->directory . '/request.lock', 'c+');
        if ($lock === false) {
            return $unavailable;
        }
        if (!flock($lock, LOCK_EX | LOCK_NB)) {
            fclose($lock);
            return $unavailable; // Another request is in progress; retry later.
        }
        try {
            if (is_file($path)) {
                $entry = json_decode((string) @file_get_contents($path), true);
                if (is_array($entry) && isset($entry['expires'], $entry['result']['status']) &&
                    $entry['expires'] > time()) {
                    return array_merge($entry['result'], ['source' => 'cache']);
                }
            }
            // Respect the provider's recommended pace even across different species.
            $last = (float) stream_get_contents($lock);
            if (microtime(true) - $last < 1.0) {
                return $unavailable;
            }
            rewind($lock);
            ftruncate($lock, 0);
            if (fwrite($lock, (string) microtime(true)) === false || !fflush($lock)) {
                return $unavailable;
            }
            $result = $load();
            // Refresh license metadata daily. Avoid repeated misses and failures too.
            $ttl = match ($result['status']) {
                'ok' => 86400, 'not_found' => 900, default => 60,
            };
            $entry = ['expires' => time() + $ttl, 'result' => $result];
            if (@file_put_contents($path, json_encode($entry, JSON_THROW_ON_ERROR), LOCK_EX) === false) {
                error_log('Could not write photo cache entry.');
                return $unavailable;
            }
            return array_merge($result, ['source' => 'api']);
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}
