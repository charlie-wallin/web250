<?php
require_once __DIR__ . '/../../private/initialize.php';
require_admin(); // Must be checked even when someone types this URL directly.
$admin_nav = true;
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Admin Sandbox</title></head><body>
<?php require __DIR__ . '/../nav.php'; ?>
<h1>Sandbox 1: Admin only</h1>
<p>You have permission to open this page.</p>
<p><a href="../sandbox_roles.php">Return to role sandbox</a></p>
</body></html>
