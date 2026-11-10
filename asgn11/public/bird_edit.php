<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/private/initialize.php';

$error = '';

// On GET the ID comes from the URL. On POST it comes from the hidden form field.
// We validate either source as a positive integer before using it.
$id_source = $_SERVER['REQUEST_METHOD'] === 'POST' ? INPUT_POST : INPUT_GET;
$id = filter_input(
    $id_source,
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Reuse the Bird object that was loaded from MySQL, then replace its values
    // with the submitted form values before calling update().
    $bird->common_name = trim((string) ($_POST['common_name'] ?? ''));
    $bird->scientific_name = trim((string) ($_POST['scientific_name'] ?? ''));
    $bird->family_name = trim((string) ($_POST['family_name'] ?? ''));
    $bird->primary_habitat = trim((string) ($_POST['primary_habitat'] ?? ''));
    $bird->seasonal_status = trim((string) ($_POST['seasonal_status'] ?? ''));
    $bird->description = trim((string) ($_POST['description'] ?? ''));

    if (
        $bird->common_name === '' ||
        $bird->scientific_name === '' ||
        $bird->family_name === '' ||
        $bird->primary_habitat === '' ||
        $bird->seasonal_status === '' ||
        $bird->description === ''
    ) {
        $error = 'Please complete every field.';
    } elseif ($bird->update()) {
        header('Location: bird.php?id=' . $bird->id);
        exit;
    } else {
        $error = 'The bird could not be updated.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Update Bird</title>
</head>
<body>
    <h1>Update Bird</h1>
    <p>Bird ID: <?= $bird->id ?></p>

    <?php if ($error !== ''): ?>
        <p><?= h($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="id" value="<?= $bird->id ?>">

        <p>
            <label for="common_name">Common Name</label><br>
            <input id="common_name" name="common_name" value="<?= h($bird->common_name) ?>" required>
        </p>

        <p>
            <label for="scientific_name">Scientific Name</label><br>
            <input id="scientific_name" name="scientific_name" value="<?= h($bird->scientific_name) ?>" required>
        </p>

        <p>
            <label for="family_name">Family Name</label><br>
            <input id="family_name" name="family_name" value="<?= h($bird->family_name) ?>" required>
        </p>

        <p>
            <label for="primary_habitat">Primary Habitat</label><br>
            <input id="primary_habitat" name="primary_habitat" value="<?= h($bird->primary_habitat) ?>" required>
        </p>

        <p>
            <label for="seasonal_status">Seasonal Status</label><br>
            <input id="seasonal_status" name="seasonal_status" value="<?= h($bird->seasonal_status) ?>" required>
        </p>

        <p>
            <label for="description">Description</label><br>
            <textarea id="description" name="description" rows="5" cols="60" required><?= h($bird->description) ?></textarea>
        </p>

        <button type="submit">Update Bird</button>
    </form>

    <p><a href="bird.php?id=<?= $bird->id ?>">Cancel</a></p>
</body>
</html>
