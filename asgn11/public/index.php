<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/private/initialize.php';

$bird_count = Bird::count_all();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>WEB-250 asgn10</title>
</head>
<body>
    <h1>WEB-250 asgn10</h1>
    <p>Bird records: <?= $bird_count ?></p>
    <p><a href="birds.php">Bird directory</a></p>
</body>
</html>
