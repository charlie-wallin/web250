# WEB-250 Assignment 12 — Instructor guide

## Teaching decision

This rewrite keeps the previous learning goals and 100-point scope while providing a common working foundation and seven concrete edits. It addresses both possible causes of the split: students who need another explanation and students who did not have time to assemble all of the earlier pieces.

Distribute the **student ZIP only** to the class. It contains the moderately commented starter, both completed practice sandboxes, the full tutorial, and setup guide. Keep the teacher solution, this guide, transcript, and validation report for your own preparation. The tutorial deliberately includes the required replacement code; students are allowed to use it.

## What changed from the earlier asgn12

- Everyone begins with registration/login/logout, Bird CRUD, Composer, and `.env` support already in place.
- Students edit four files through seven marked regions, instead of building six admin pages and all supporting methods from broad directions.
- Forms, validation, CSRF helpers, and page guards are supplied and traced in context.
- The first sandbox runs without a database. The second can run before T03 because it has its own completed read-only Member example.
- Each tutorial step includes the exact file, replacement block, explanation, browser result, and a question.
- A README test record and four short explanations provide evidence of understanding without requiring another feature or essay.
- Existing plain HTML styling, branch `dev-admin-roles`, webhost requirement, two Moodle links, and full-credit resubmission policy remain.

## Suggested delivery

Record the five transcript clips separately. Students can return to the clip that matches their current marker. For a live Zoom meeting, use the first sandbox and one direct-URL denial as the opening demonstration, then let students complete and check one marker before showing the next.

| Work block | Teaching emphasis | Check before moving on |
|---|---|---|
| Setup and Sandbox 1 | Boolean checks, null, roles, a guard that exits | Student can predict all three scenarios. |
| T01–T02 | Real database role and shared menu | Admin opens admin home; member gets 403; name appears. |
| Sandbox 2 and T03–T04 | Familiar Bird reading pattern reused for Member | Student can trace one row into one object and one table cell. |
| T05 | POST, validation, password hash, reusable insert helper | A created test account can log in with the chosen password. |
| T06 | Pre-filled form, exclude current ID, explicit UPDATE columns | Original password still works; self-demotion fails. |
| T07 and final tests | GET confirmation, checked POST, exact record ID | Cancel does nothing; confirm deletes only the disposable account. |

Allow students who are already comfortable to work ahead through the same checkpoints. Extensions are not graded or required. A useful extra conversation is to ask them to trace a direct URL request or explain why a fresh database role is read for each request.

## Prepare the screencast

1. Use the supplied starter as `web250/asgn12`, with the two sandboxes as its sibling. Keep the completed teacher folder available for comparison.
2. Run Composer and configure `.env`. Prepare a fresh demonstration database or use clearly disposable accounts in your own course database.
3. Keep one ordinary member and one original admin throughout the demo. First name Charlie with username `admin_demo` makes the distinction visible.
4. Promote only the intended account through phpMyAdmin. Do not create a public admin-promotion script.
5. Use your own practice passwords and hide them during recording; do not display `.env` values or database password hashes.
6. Make one or two disposable accounts for Create/Update/Delete. Confirm identity before deleting.
7. If comparing teacher and starter against different databases on the same host, log out between copies or use different browser profiles; both use the same Assignment 12 session name.

The teacher app's folder name may remain `asgn12_teacher_solution`; its own URL follows that name. Sandbox 2 specifically loads the `asgn12` folder. The transcript builds in the starter so its paths remain consistent for students.

## Brief answer notes

### Sandbox 1

`null` represents no signed-in member. `is_admin()` returns a Boolean; `require_admin()` uses the result to stop unauthorized execution. `is_member()` includes admin because admins inherit the ability to manage birds. Hiding a link affects what is displayed, while a guard controls the actual PHP request. The sandbox fixture is a local teaching device; the real application reads its role from a stored member record.

### Sandbox 2

PDO returns an associative row. `from_row()` constructs and returns a Member object. `find_all()` collects those objects in an array. The page loops through the array to print escaped properties. `find_by_id()` returns one object or `null`; the expanded if and the ternary have the same meaning in this example. A malformed ID produces 400; a positive ID with no matching row produces 404 for an authorized admin. The guard rejects other users before protected reads.

### Four README explanations

| Question | Essential idea |
|---|---|
| Why guard when the link is hidden? | A visitor can type the URL or submit directly. Each request must be authorized on the server before protected work. |
| What does `from_row()` return? | A Member object populated from one database row. The member-list page loops through objects and prints their properties. |
| Why does Update preserve the password? | It has no password input and its explicit UPDATE column list omits `password_hash`. No second hashing occurs. |
| Why GET confirmation then POST? | Opening a link should show the intended account, not delete it. A checked confirmation POST performs the destructive change. |

Accept accurate student wording. A short explanation is enough. If a student's code works but an explanation is unclear, identify that specific concept for revision instead of asking them to redo the entire project.

## Debugger suggestions

Use the existing VS Code/Xdebug setup from the course. Add breakpoints rather than introducing a new debugger installation.

| Breakpoint | What to inspect |
|---|---|
| `current_member()`, just before `find_by_id()` | Numeric member ID from the session; returned object's current role. |
| `require_admin()`, at the condition | Compare member and admin requests; observe `exit` on denial. |
| `Member::find_all()`, inside the fetch loop | One associative `$row`, then the new object and array count. |
| `public/admin/new_member.php`, before `set_password()` | Validated fields and the move into `create_by_admin()`; avoid showing the password on screen. |
| `insert_with_role()`, at `execute()` | Named values go to the prepared INSERT. Do not expand the password hash during the recording. |
| `update_by_admin()`, before `execute()` | Target ID versus acting admin ID; absence of password in SQL. |
| `delete_member.php`, inside the POST branch | GET does not reach this branch; valid POST checks the token before deletion. |

## Assessment and resubmissions

Use the tutorial's original 100-point rubric. Check actual behavior, supplied safeguards that should remain intact, the role test record, and the four explanations. The sandboxes earn no points and are not submitted. Do not grade an optional experiment or infer a deduction solely from copied tutorial code.

For work below 100, identify the narrow correction needed for full-credit resubmission—for example, “Restore the guard at the top of edit_member.php and confirm that a member receives 403 when entering that URL.” Distinguish an environment/setup problem from misunderstanding the PHP flow.

## Boundaries of this example

This is a course application using the established structure. It does not add password reset, email verification, a routing framework, images/API features, or an MVC migration. The existing Logout action clears the session when its link is visited; the tutorial's POST-only deletion rule concerns database records. More extensive account/session policies can be taught separately.

The supplied validation report describes the actual checks performed. Your own MAMP/XAMPP and public host settings still need their usual setup and deployment test.
