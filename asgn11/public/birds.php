<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/private/initialize.php';

$birds = Bird::find_all();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Bird Directory</title>
</head>
<body>
    <h1>Bird Directory</h1>

    <p><a href="bird_new.php">Create Bird</a></p>

    <?php if ($birds === []): ?>
        <p>No birds were found.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th scope="col">Common Name</th>
                    <th scope="col">Scientific Name</th>
                    <th scope="col">Primary Habitat</th>
                    <th scope="col">Seasonal Status</th>
                    <th scope="col">Details</th>
                    <th scope="col">Update</th>
                    <th scope="col">Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($birds as $bird): ?>
                    <tr>
                        <td><?= h($bird->common_name) ?></td>
                        <td><?= h($bird->scientific_name) ?></td>
                        <td><?= h($bird->primary_habitat) ?></td>
                        <td><?= h($bird->seasonal_status) ?></td>
                        <td><a href="bird.php?id=<?= $bird->id ?>">Details</a></td>
                        <td><a href="bird_edit.php?id=<?= $bird->id ?>">Update</a></td>
                        <td><a href="bird_delete.php?id=<?= $bird->id ?>">Delete</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <p><a href="index.php">Back to index</a></p>
</body>
</html>
