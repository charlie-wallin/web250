<?php
// Usage from web250: php asgn13_sandbox/check_bird_api.php asgn13
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
$project = $argv[1] ?? 'asgn13';
require_once $project . '/private/classes/JsonHttpClient.php';
require_once $project . '/private/classes/PhotoCache.php';
require_once $project . '/private/classes/BirdImageAPI.php';
$data = json_decode(file_get_contents(__DIR__ . '/fixtures/cardinal.json'), true, 512, JSON_THROW_ON_ERROR);
$failures = 0;
function check(bool $ok, string $message): void {
    global $failures;
    print ($ok ? 'PASS ' : 'FAIL ') . $message . PHP_EOL;
    if (!$ok) { $failures++; }
}
try {
    $url = BirdImageAPI::build_url('Cardinalis cardinalis');
    parse_str((string) parse_url($url, PHP_URL_QUERY), $params);
    check(str_starts_with($url, 'https://api.inaturalist.org/v1/observations?') &&
        ($params['taxon_name'] ?? '') === 'Cardinalis cardinalis' &&
        ($params['photo_license'] ?? '') === 'cc0,cc-by' &&
        ($params['per_page'] ?? '') === '5', 'Encoded, bounded API request');
} catch (Throwable $e) { check(false, 'A01: ' . $e->getMessage()); }
$photo = BirdImageAPI::select_photo($data, 'Cardinalis cardinalis');
check(($photo['license'] ?? '') === 'cc-by', 'Skip wrong species and restricted photo');
check(($photo['url'] ?? '') === 'https://inaturalist-open-data.s3.amazonaws.com/photos/33/medium.jpg', 'Select medium image URL');
check(($photo['source_url'] ?? '') === 'https://www.inaturalist.org/photos/33' && !empty($photo['attribution']), 'Preserve photo credit and source');
check(BirdImageAPI::select_photo($data, 'No matching species') === null, 'Wrong name returns null');
check(BirdImageAPI::select_photo(['results' => []], 'Cardinalis cardinalis') === null, 'Empty results return null');
$data['results'][1]['photos'][1]['url'] = 'javascript:alert(1)';
check(BirdImageAPI::select_photo($data, 'Cardinalis cardinalis') === null, 'Reject untrusted URL');
print $failures === 0 ? "All offline checks passed.\n" : "$failures check(s) failed. Complete A01/A02.\n";
exit($failures === 0 ? 0 : 1);
