<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/private/initialize.php';

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($id === false || $id === null) {
    http_response_code(400);
    exit('Invalid bird ID.');
}

$bird = Bird::find_by_id($id);

if ($bird === null) {
    http_response_code(404);
    exit('Bird not found.');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= h($bird->common_name) ?></title>
</head>
<body>
    <h1><?= h($bird->common_name) ?></h1>

    <dl>
        <dt>ID</dt>
        <dd><?= $bird->id ?></dd>

        <dt>Scientific Name</dt>
        <dd><?= h($bird->scientific_name) ?></dd>

        <dt>Family</dt>
        <dd><?= h($bird->family_name) ?></dd>

        <dt>Primary Habitat</dt>
        <dd><?= h($bird->primary_habitat) ?></dd>

        <dt>Seasonal Status</dt>
        <dd><?= h($bird->seasonal_status) ?></dd>

        <dt>Description</dt>
        <dd><?= h($bird->description) ?></dd>
    </dl>

    <p><a href="bird_edit.php?id=<?= $bird->id ?>">Update this bird</a></p>
    <p><a href="bird_delete.php?id=<?= $bird->id ?>">Delete this bird</a></p>
    <p><a href="birds.php">Back to bird directory</a></p>
</body>
</html>
