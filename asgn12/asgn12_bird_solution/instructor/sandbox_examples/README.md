# Optional Sandbox Solutions - Assignment 12

These **ungraded, optional** pages correspond to the two sandbox exercises in the student assignment. They are small practice pages, NOT the six final Admin CRUD pages.

To demonstrate them, copy the files under `public/` into the matching locations of a working *sandbox copy* of Assignment 11 or 12 (which already has `private/`, Composer, `.env`, and `nav.php`). No additional database setup is needed beyond the existing `members` table. Then run your local PHP server as usual.

- Sandbox 1: `public/sandbox_roles.php` and `public/admin/sandbox_admin_only.php`.
- Sandbox 2: `public/admin/sandbox_members.php` and `public/admin/sandbox_member.php`.

For Sandbox 2, make sure `Member::find_all()` and `Member::find_by_id()` exist before opening the pages. Delete or archive these temporary demonstration pages after the sandbox; the graded solution already provides complete, protected Admin pages.

**Never commit credentials.** These files contain no database password or real account data.
