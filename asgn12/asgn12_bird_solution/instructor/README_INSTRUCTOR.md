# Assignment 12 - Instructor Notes

## Ready-to-record files

- `asgn12_screencast_transcript.md`: Narration with on-screen directions and recommended breakpoint stops.
- `qa_mock_tests.php`: Dependency-free checks for the core PHP logic; run with `php instructor/qa_mock_tests.php`.
- `../README.md`: Local setup, security, three-role menu, and step-by-step browser tests.
- `../../web250_asgn12_revised_assignment.md`: Editable student-facing instructions and 100-point rubric (in the ZIP root).

## Copy/paste lesson highlights

**Main new requirement:** The top menu must display **`Logout, Charlie`** for a logged-in account whose `first_name` is Charlie. It must not display Login or Register to a signed-in person. Administrators additionally see Manage Members; ordinary members do not. The same shared menu works from the `public/admin/` subfolder.

**Why no name in `$_SESSION`?** The session saves `member_id`; `current_member()` retrieves the current `first_name` and `role`. Editing a profile or changing a role in MySQL is reflected on the next request.

**Why still require_admin()?** Hiding Manage Members is an interface choice; authorization has to be checked on every requested Admin page, including direct URL attempts.

**What should not be changed?** Avoid refactoring earlier working Bird code or introducing MVC. Keep plain HTML tables/forms and PDO.

**Classroom troubleshooting:** If the page is blank, turn on PHP error logging locally and inspect the server log. Check the terminal's working directory, `composer install`, `.env` location, MySQL port, existing table column names, and the browser URL. Do not reveal passwords or copy `.env` into GitHub to fix an installation problem.
