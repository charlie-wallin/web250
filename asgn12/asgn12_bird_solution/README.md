# WEB-250 Assignment 12 - WNC Birds Instructor Reference

**What it demonstrates:** Personalized navigation (`Logout, FirstName`), member/admin authorization, administrator member Create/Read/Update/Delete, PDO Active Record, sessions, Composer, `.env`, and HTML forms without CSS.

This **instructor solution** is an example you can walk through in a screencast. It builds on the structure of the revised Assignment 11 solution and deliberately avoids MVC refactoring. The complete reference app is in this directory; the teaching script is in `instructor/asgn12_screencast_transcript.md`.

## Quick setup for your MAMP/XAMPP demonstration

1. Place this folder in your `web250` development area. Open the folder containing `composer.json` in VS Code.
2. Run `composer install` in that folder. This installs `vlucas/phpdotenv` and creates `vendor/`. The ZIP intentionally does not include `vendor/`.
3. Copy `.env.example` to `.env` in this **project root**, at the same level as `composer.json`. Enter the correct MySQL host, port, user, password, and database name. Keep `.env` out of GitHub and off-camera.
4. Use a test copy of your existing `wnc_birds` database containing both `birds` and `members` tables. The `members` table needs `id`, `first_name`, `last_name`, `email`, `username`, `password_hash`, and `role`. If needed, compare with `sql/optional_schema.sql`; it is only a reference, not a migration to run over an existing database.
5. This Bird class expects `id`, `common_name`, `scientific_name`, `family_name`, `primary_habitat`, `seasonal_status`, and `description`. **If your real Assignment 11 Bird class/table is different, keep your original working Bird class and Bird pages** and use the new Member, authorization, and Admin components from this sample. Do not overwrite your existing records.
6. In VS Code's terminal, from the folder containing `composer.json`, run:

   ```bash
   php -S localhost:55000 -t public
   ```

7. Visit `http://localhost:55000/index.php`. The web server should expose `public/`, not the entire project root. When using MAMP/XAMPP Apache instead, make sure your private files are not web-accessible. `.gitignore` alone does not protect files on the webhost.
8. Register a regular member through `signup.php`. To prepare a separate **test** administrator, register another account and carefully promote exactly that username using phpMyAdmin:

   ```sql
   UPDATE members SET role = 'admin' WHERE username = 'admin_demo';
   ```

   Verify the affected account and then log out and log back in. Never deploy a public "promote to admin" script.

## Expected navigation (the new Assignment 12 requirement)

| Who is browsing? | Expected menu |
|---|---|
| Visitor | Home, Birds, Login, Register |
| Member whose first name is Charlie | Home, Birds, Create Bird, **Logout, Charlie** |
| Admin whose first name is Charlie | Home, Birds, Create Bird, Manage Members, **Logout, Charlie** |

- `public/nav.php` is the **only** navigation partial. All the standard bird pages include it; Admin pages set `$admin_nav = true` before including it, so relative links are correct.
- `login.php` uses `password_verify()` then `log_in($member)`.
- `log_in()` stores **only** `$_SESSION['member_id']` and regenerates the session ID.
- `current_member()` calls `Member::find_by_id()` and reads the **current** first name/role from MySQL. This is why editing the signed-in administrator's own first name updates the greeting at the next request.
- The user's first name goes through `h()` to escape HTML.
- Signed-in users do **not** see Login or Register. Typing those URLs while signed in redirects to Birds.
- Admin links are hidden from other roles, but all Admin pages also call `require_admin()` to enforce access. Bird modifying pages call `require_member()`.

## Key code tour

| File | Instructor talking point |
|---|---|
| `private/initialize.php` | Composer autoload, project-root `.env`, session, one PDO connection |
| `private/classes/Member.php` | One Active Record for members; hydration, find, insert, update, delete |
| `private/functions.php` | Session ID, `current_member()`, role checks, HTML escaping, CSRF |
| `public/login.php` | Prepared username lookup, `password_verify()`, session login |
| `public/signup.php` | Public registration **always** creates role `member` |
| `public/nav.php` | Role-dependent links and escaped first name; correct `../` in Admin folder |
| `public/admin/index.php` | Administrator-only landing page |
| `public/admin/members.php` | Members HTML table without hashes |
| `public/admin/member.php` | Member view using prepared `find_by_id()`; 400 / 404 handling |
| `public/admin/new_member.php` | Admin Create, role allowlist, hashed password, CSRF |
| `public/admin/edit_member.php` | Admin Update, duplicate checks excluding self, unchanged hash, no self-demotion |
| `public/admin/delete_member.php` | Confirmation on GET, protected delete on POST, no self-delete |
| `public/bird_new.php`, `bird_edit.php`, `bird_delete.php` | `require_member()` before GET and POST |

The optional sandbox page examples are in `instructor/sandbox_examples/`; keep them separate from the graded application.

## Walkthrough order

1. Visit the bird directory signed out. Show `Login | Register`.
2. Sign in as a regular member named Charlie, but use a different username such as `charlie_demo`. Show `Logout, Charlie` and no Login/Register.
3. Show the login-to-navigation flow: `login.php` -> `log_in()` -> `$_SESSION['member_id']` -> `current_member()` -> `Member::find_by_id()` -> `nav.php`.
4. Type `admin/members.php` as visitor/member; confirm 403.
5. Log in as an admin. Show Manage Members and the personalized greeting; demonstrate `public/admin/` navigation links.
6. View members, create a disposable member, and update a member's name/role.
7. Edit the signed-in administrator's own first name and show the greeting change without logging out.
8. Show delete confirmation, cancel, then POST to delete a disposable member; verify self-delete is refused.
9. Show the role rules, CSRF token, prepared statements, password hashing, and Git/deployment requirements.

## Role testing table

| Action | Visitor | Member | Admin |
|---|---|---|---|
| View birds | Yes | Yes | Yes |
| Change birds | No (403) | Yes | Yes |
| Manage members | No (403) | No (403) | Yes |
| View Manage Members link | No | No | Yes |

Run these tests with direct URLs, not just visible links. Also test invalid IDs, missing form tokens, duplicate username/email, admin self-demotion/self-delete, changed role in MySQL, and updating a member without changing the password hash.

## Git / webhost notes

- Suggested student development branch: `dev-admin-roles`, then merge to `main` after testing.
- Commit `composer.json`, `composer.lock` (once generated), `.env.example`, PHP files, and README. Do **not** commit `.env` or `vendor/`. The package has `.gitignore` rules.
- Host the app with only `public/` web-accessible whenever possible. The `.env`, `private/`, `vendor/`, and SQL files should not be reachable by a URL.
- A host without Composer may require privately uploading the installed `vendor/` folder. Keep it out of GitHub.
- Test again on the webhost with a test Admin account before grading students.

## Scope of verification

Every included PHP source file has been syntax-checked with `php -l`. The `instructor/qa_mock_tests.php` test suite runs without MySQL and verifies the role logic, personalized navigation, member CRUD model behavior, and protected Admin page guards. It does **not** simulate real web requests, a live database, installed Composer packages, or your actual MAMP/XAMPP setup. Please complete the manual browser/database checklist above before recording.
