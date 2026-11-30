<?php
require_once __DIR__ . '/../shared/JsonHttpClient.php';
// Start offline so everyone can examine the exact same nested JSON.
$live = false; // Change to true only for one live test; change back afterwards.
$name = 'Cardinalis cardinalis';
$params = [
    'taxon_name' => $name,
    'photos' => 'true',
    'photo_license' => 'cc0,cc-by',
    'quality_grade' => 'research',
    'per_page' => 5
];
$url = 'https://api.inaturalist.org/v1/observations?' .
    http_build_query($params, '', '&', PHP_QUERY_RFC3986);
function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
try {
    if ($live) {
        $data = JsonHttpClient::get($url);
    } else {
        $json = file_get_contents(__DIR__ . '/../fixtures/cardinal.json');
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    }
    $error = '';
} catch (Throwable $e) {
    $data = ['results' => []];
    $error = $e->getMessage();
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>My first API</title>
</head>

<body>
    <h1>My first API</h1>
    <p>Mode: <?php print $live ? 'Live API' : 'Synthetic offline fixture (not real observations)'; ?></p>
    <p>Request URL: <?php print h($url); ?></p>
    <?php if ($error !== '') { ?><p><?php print h($error); ?></p><?php } ?>
    <p>Returned observations: <?php print count($data['results']); ?></p>
    <h2>JSON (formatted for readability)</h2>
    <pre><?php print h(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?></pre>
    <h2>Selected values</h2>
    <?php foreach ($data['results'] as $observation) { ?>
        <p><?php print h($observation['taxon']['name'] ?? 'Unknown'); ?>:
            <?php print h($observation['photos'][0]['license_code'] ?? 'No license'); ?></p>
    <?php } ?>
</body>

</html>