<?php

declare(strict_types=1);

$private_path = __DIR__;

require_once $private_path . '/functions.php';
require_once $private_path . '/db_credentials.php';
require_once $private_path . '/classes/Database.php';
require_once $private_path . '/classes/Bird.php';

$pdo = Database::connect();
Bird::set_database($pdo);
