<?php
// Instructor sandbox 1: copy this file into the application's public/ folder.
require_once dirname(__DIR__) . '/private/initialize.php';
$member = current_member();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Role Sandbox</title></head><body>
<?php require __DIR__ . '/nav.php'; ?>
<h1>Sandbox 1: Personalization and roles</h1>
<p>First name: <?php print $member ? h($member->first_name) : 'Visitor'; ?></p>
<p>Role: <?php print $member ? h($member->role) : 'visitor'; ?></p>
<?php if (is_member()) { ?><p>You can maintain bird records.</p><?php } ?>
<?php if (is_admin()) { ?>
<p><a href="admin/sandbox_admin_only.php">Try the Admin-only sandbox page</a></p>
<?php } ?>
<p>Now log out and try typing the admin page's URL directly.</p>
</body></html>
