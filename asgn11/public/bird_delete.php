<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/private/initialize.php';

$message = '';
$is_deleted = false;

// GET displays the confirmation page. POST performs the actual delete.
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
    exit('Bird not found. It may already have been deleted.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // The delete does not happen when the user first follows the Delete link.
    // It happens only after the confirmation form is submitted with POST.
    if ($bird->delete()) {
        $is_deleted = true;
        $message = $bird->common_name . ' was deleted.';
    } else {
        $message = 'The bird could not be deleted.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Delete Bird</title>
</head>
<body>
    <h1>Delete Bird</h1>

    <?php if ($is_deleted): ?>
        <p><?= h($message) ?></p>
        <p><a href="birds.php">Return to bird directory</a></p>
    <?php else: ?>
        <p>You are about to delete:</p>

        <ul>
            <li>ID: <?= $bird->id ?></li>
            <li>Common Name: <?= h($bird->common_name) ?></li>
            <li>Scientific Name: <?= h($bird->scientific_name) ?></li>
        </ul>

        <p><strong>Do you really want to delete this bird?</strong></p>

        <form method="post">
            <input type="hidden" name="id" value="<?= $bird->id ?>">
            <button type="submit">Yes, Delete Bird</button>
        </form>

        <p><a href="birds.php">Cancel</a></p>
    <?php endif; ?>
</body>
</html>
