# WEB-250 Assignment 12 — Validation report

**Package:** New tutorial rewrite, November 19, 2026  
**PHP test runtime:** 8.4.27  
**Database test runtime:** MariaDB 11.8.6  
**Application requirement:** PHP 8.1+ with PDO MySQL; the course uses MAMP/XAMPP

## Results

- **54 course PHP source files passed syntax checks:** 22 in the student application, 22 in the teacher application, and 10 in the two sandboxes.
- **153 automated HTTP/database checks passed** against the actual PHP application and a disposable MariaDB database. The count includes assertions for individual page requests, form availability, database results, and tutorial progression.
- The test server log contained **no PHP warnings, fatal errors, or deprecation messages**.
- The exact seven replacement blocks were read from the written tutorial and applied in order to a fresh copy of the student starter. Each checkpoint worked, and every resulting course PHP file matched the teacher solution byte for byte.
- Composer successfully resolved and installed the dependency set. The resulting `composer.lock` is included in both applications; students install from that lock file.

## Behaviors exercised

| Area | Checks performed |
|---|---|
| Setup/schema | Actual schema import; repeat import preserved an existing record; real PDO MySQL connection and Composer autoload. |
| Visitor/member/admin access | Public bird pages; all six admin pages through GET and POST; all three Bird write pages; role-appropriate outcomes. |
| Registration/login/logout | Registration ignores submitted admin role; created accounts can log in; logout revokes access and restores visitor navigation. |
| Navigation | Visitor/member/admin links; current first name; hidden Login/Register after sign-in; correct relative links on nested admin pages. |
| Member reads | Directory; selected member; missing, malformed, zero, array-shaped, and nonexistent IDs. |
| Admin Create | Both allowed roles; stored hash differs from plaintext; valid login; duplicate account rejection; invalid role and array-shaped field rejection. |
| Admin Update | Actual saved values; unchanged username accepted; another account's duplicate email rejected; stored password hash preserved exactly. |
| Account safeguards | Self-demotion rejected; forged self-delete rejected; another account's role change takes effect on the next request; a deleted account's existing session loses permission. |
| HTML output | Current first name containing markup is escaped in the shared menu. |
| CSRF | Missing token denied on Create; invalid tokens denied on Create, Update, and Delete without changing records. |
| Admin Delete | GET changes nothing and displays the intended account; confirmed POST removes exactly one other account; later detail request returns 404. |
| Inherited Bird CRUD | Real Create, Update, and confirmed Delete as a member; GET does not delete. |
| Sandbox 1 | Visitor/member/admin fixtures; expected labels; direct protected-page access. |
| Sandbox 2 | Real shared session and database role; denied visitor/member; allowed admin; directory/detail and 400/404 cases. |
| Tutorial progression | Unmodified starter denies admin; T01–T07 enable the stated behavior in sequence using the actual tutorial snippets. |

## Scope of validation

These checks used PHP's local development server and a temporary test database. They did not connect to the instructor's existing database, students' repositories, MAMP/XAMPP installations, or public webhosts. No actual user accounts or course data were changed.

The test server does not interpret Apache `.htaccess`, so the included Apache access rules still need the host check described in the setup guide. Users must supply their own `.env` values, run Composer, confirm their existing schema, and test their final host configuration.

The deliverable archives omit real `.env` files, passwords, generated `vendor/`, test databases, QA fixtures, and runtime-installation files. The student ZIP contains only the starter, the two practice sandboxes, and student-facing instructions. The completed runnable application and instructor notes are distributed separately.
