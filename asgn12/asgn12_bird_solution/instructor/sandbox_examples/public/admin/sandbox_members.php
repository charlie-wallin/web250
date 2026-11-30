<?php
require_once __DIR__ . '/../../private/initialize.php';
require_admin();
$members = Member::find_all();
$admin_nav = true;
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Members Sandbox</title></head><body>
<?php require __DIR__ . '/../nav.php'; ?>
<h1>Sandbox 2: Member directory</h1>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Name</th><th>Username</th><th>Role</th><th>Action</th></tr>
<?php foreach ($members as $member) { ?>
<tr>
<td><?php print (int) $member->id; ?></td>
<td><?php print h($member->first_name . ' ' . $member->last_name); ?></td>
<td><?php print h($member->username); ?></td>
<td><?php print h($member->role); ?></td>
<td><a href="sandbox_member.php?id=<?php print (int) $member->id; ?>">View</a></td>
</tr>
<?php } ?>
</table>
</body></html>
