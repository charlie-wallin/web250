<?php
require_once __DIR__ . '/../shared/JsonHttpClient.php';
require_once __DIR__ . '/../shared/PhotoCache.php';
require_once __DIR__ . '/SalamanderImageAPI.php';
function h($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
$live = false; // Local practice: use the fixture first, then try one live lookup.
$name = 'Plethodon glutinosus';
if ($live) {
    $api = new SalamanderImageAPI(__DIR__ . '/cache');
    $result = $api->find_photo($name);
    $photo = $result['photo'];
} else {
    $data = json_decode(file_get_contents(__DIR__ . '/../fixtures/salamander.json'), true, 512, JSON_THROW_ON_ERROR);
    $photo = SalamanderImageAPI::select_photo($data, $name);
    $result = ['status' => $photo === null ? 'not_found' : 'ok', 'source' => 'fixture'];
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Salamander API</title></head><body>
<h1>Northern Slimy Salamander</h1>
<p>Scientific name: <?php print h($name); ?></p>
<p>Source: <?php print h($result['source']); ?> | Status: <?php print h($result['status']); ?></p>
<?php if ($photo !== null) { ?>
    <?php if ($live) { ?>
        <figure><img src="<?php print h($photo['url']); ?>" alt="Northern slimy salamander" referrerpolicy="no-referrer">
            <figcaption><?php print h($photo['attribution']); ?> (<?php print h(strtoupper($photo['license'])); ?>)
            | <a href="<?php print h($photo['source_url']); ?>">Photo source and license terms</a></figcaption></figure>
    <?php } else { ?>
        <p>Offline simulation only: no external photo or source link is loaded.</p>
        <p>Selected URL (synthetic): <?php print h($photo['url']); ?></p>
        <p>Selected license: <?php print h($photo['license']); ?></p>
        <p>Selected credit: <?php print h($photo['attribution']); ?></p>
    <?php } ?>
<?php } elseif ($result['status'] === 'not_found') { ?>
    <p>No suitable openly licensed photograph was found.</p>
<?php } else { ?>
    <p>Photograph temporarily unavailable.</p>
<?php } ?>
</body></html>
