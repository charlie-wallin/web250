# WEB-250 Assignment 12 — Instructor Screencast Transcript

## Recording plan

**Purpose:** Build the assignment from the distributed starter while explaining what each change accomplishes.  
**Suggested length:** Five clips, approximately 35–40 minutes total **including** typing, browser tests, and short pauses. The spoken sections are meant to be read naturally; the screen actions supply the rest of the time.  
**Format:** Plain PHP/HTML, PDO, MySQL, the existing Active Record classes, Composer, and `.env`.  
**Student practice:** Both sandboxes are optional, ungraded, and not submitted.

| Clip | Approximate length | Focus |
|---|---:|---|
| 1 | 7 minutes | Working starting point, authentication/authorization, Sandbox 1 |
| 2 | 7 minutes | T01 permission check and T02 personalized navigation |
| 3 | 7 minutes | Sandbox 2, T03 directory, T04 one member |
| 4 | 8 minutes | T05 Create and T06 Update |
| 5 | 8 minutes | T07 Delete, role tests, README and submission |

Record each clip separately if possible. Students who already understand a section can move to its checkpoint, while students who need more time can replay one small section.

### Prepare before recording

1. Use a **fresh copy of the student `asgn12` starter** for the live demonstration. Keep `asgn12_teacher_solution` open in a second VS Code window as your reference. Do not copy the finished solution over the demonstration starter.
2. Follow the package setup guide: Composer dependencies installed, the root `.env` configured, MySQL running, and the supplied column names checked against the database. Use disposable course data for these demonstrations.
3. Keep the two folders beside each other under `web250`: `asgn12/` and `asgn12_sandbox/`.
4. Open the normal local address. With a server serving `htdocs` on port 55000, the starting page is `http://localhost:55000/web250/asgn12/public/index.php`. If your already configured local server uses another base address, retain it consistently.
5. Prepare these test accounts through public registration. Choose your own local demonstration passwords; they are not part of the recording or student README.

| Account | First name | Username | Starting role | Use |
|---|---|---|---|---|
| Instructor demonstration | Charlie | `admin_demo` | Promote to `admin` | Demonstrate member administration |
| Ordinary member | Morgan | `member_demo` | `member` | Demonstrate bird access and denied admin access |

Use clearly fictional email addresses for test data, such as `admin_demo@example.test` and `member_demo@example.test`. They only need to be distinct in this teaching database; this app does not send email.

6. Promote only the intended instructor demonstration account in phpMyAdmin:

```sql
UPDATE members
SET role = 'admin'
WHERE username = 'admin_demo';
```

Check the username and affected row before proceeding. Do not create a public PHP page that promotes users.

7. Have the student tutorial available beside VS Code. Its T01–T07 replacement blocks match the markers in the files. When a method is replaced, replace the existing block **inside the class**; do not paste a second method with the same name.
8. Before sharing your screen, close `.env` and any real account pages. Show `.env.example` when discussing configuration.

### Marker map for the recording

| Marker | File inside `asgn12/` | Finished behavior |
|---|---|---|
| T01 | `private/functions.php` | `is_admin()` recognizes the current account's database role |
| T02 | `public/nav.php` | One shared menu displays the first name beside Logout and the correct links |
| T03 | `private/classes/Member.php` | `find_all()` returns Member objects for the directory |
| T04 | `public/admin/member.php` | The details page retrieves the selected member |
| T05 | `private/classes/Member.php` | The protected admin creation path inserts an account |
| T06 | `private/classes/Member.php` | The protected update path saves permitted fields |
| T07 | `private/classes/Member.php` | The protected delete path removes a different member |

---

## Clip 1 — Start with a working application

**On screen:** The assignment introduction and permission table. Then the running starter home page.

**Say:**

“Assignment 12 continues the bird application we have already been building. We are adding an administrator area, and we are making the menu respond to the person who is signed in.

“I have supplied a common starting project for this tutorial. That gives everyone the same filenames and the same working foundation. Registration, login, logout, the database connection, and the bird pages are already provided. You will work through seven marked changes rather than try to rebuild those earlier features while learning the new material.

“You may use the code blocks in the tutorial. The important work is finding the correct location, predicting what the change will do, running it, and checking the result. After each section, stop at the checkpoint. If the checkpoint does not work, solve that small problem before adding the next piece.”

**Do:** Open Birds while signed out. Open a bird's detail page. Point out Login and Register.

**Say:**

“A visitor can read the bird information without an account. A member can also create, update, and delete birds. An administrator has those bird permissions and can manage member accounts.

“These are two related questions. Authentication asks, ‘Who is signed in?’ Authorization asks, ‘What is this person allowed to do?’ A correct username and password identify an account. The account's role determines which protected pages that account may use.”

**On screen:** VS Code's Explorer, showing `private/`, `public/`, and `public/admin/`.

**Say:**

“The private folder contains our setup code, helper functions, and classes. The public folder contains pages the browser requests. Our new member-management pages are together in `public/admin`.

“You will see intentional unfinished pieces in the starter. At T01, the administrator check returns false. At T03, the member-list method returns an empty array. The three unfinished write methods return false as well. Those placeholders allow the project to run while preventing unfinished code from granting access or pretending it saved a record.

“If an admin page is denied before T01, that is expected. If the table is empty before T03, that is expected too. The tutorial tells you when each behavior should change.”

**Do:** Briefly show `composer.json` and `.env.example`, then close them.

**Say:**

“Composer supplies the external package used to read our environment file. Run `composer install` from the folder containing `composer.json`. That creates the vendor files, including the autoloader our initialization file requires.

“Our actual `.env` belongs in that same project root. It contains this project's database settings. We commit the example file, not the real password file. If the starting application cannot connect, use the setup checklist before changing role code. A database setup error and a permission error are different problems.”

### Demonstrate Sandbox 1

**On screen:** `asgn12_sandbox/01_role_checks/` and its README. Open its starting page at the address specified there.

**Say:**

“The first sandbox is deliberately small. It does not need MySQL or Composer. It uses a simulated visitor so we can concentrate on an `if` statement and a page guard.

“The simulation is selected in the PHP source. Login, Register, and Logout are only display labels in this sandbox; they do not sign anyone in or out. It is not a real login system, and we will not upload it with the assignment. In the real application, we obtain the role from the member record in MySQL.”

**Do:** Locate `$scenario` in the sandbox's `config.php`. Set it to `visitor`, save, and reload. Then change it to `member`, and finally `admin`.

**Say:**

“Before I refresh, predict which links should appear. For a visitor, I expect Login and Register. For the simulated member Morgan, I expect the signed-in labels and Morgan's first name. For the simulated administrator Charlie, I expect the administrator link and Charlie's first name.

“Now I will test something more important than the menu. I will copy the address of the protected sandbox page, change the scenario back to member, and enter that address directly.”

**Do:** Open `admin_only.php` directly as the member scenario. Repeat for visitor. Restore `admin` and reload.

**Say:**

“The page refuses the visitor and ordinary member, even though I know its address. The guard is enforcing permission on the server. Hiding a link helps the interface make sense, but the page must still decide whether the request is allowed.”

**Pause/check:** Ask students to predict what happens if the link is hidden but the guard is removed. Discuss the prediction without asking them to remove protection from the actual application.

**End of clip:** “Keep this sandbox as a reference. It is optional practice, and you do not submit it. In the next clip we will apply the same reasoning to a real account.”

---

## Clip 2 — Complete the role check and personalized menu

### T01: Recognize an administrator

**On screen:** `private/functions.php`, at `current_member()`, followed by T01.

**Say:**

“Our session stores the member's ID. The `current_member` function uses that ID to retrieve the current member record. That gives us the current first name and role from the database. We are not trusting a role sent by a browser form.

“The result can be a Member object, or it can be null. Null means that this request does not have a current member record. That could be because no one signed in, or because the account no longer exists.

“At T01, replace the temporary false result with the tutorial's completed `is_admin` function. Keep just one definition of the function.”

**Do:** Replace T01 with the matching tutorial block. Highlight its decision:

```php
$member = current_member();
return $member !== null && $member->role === 'admin';
```

**Say:**

“Both conditions must be true. We need a real member object, and that object's role must be admin. The first condition also prevents us from trying to read a property from null.

“Compare this with `is_member`. Our member permission includes both member and admin. An administrator should still be able to maintain birds.

“Now compare `is_admin` with `require_admin`. The first function answers a question and returns true or false. The second uses that answer to stop a request when permission is missing.”

**Do:** Open `public/admin/index.php`. Highlight initialization and `require_admin()` before HTML.

**Say:**

“The page initializes the application, then checks permission before protected output or a database change. The same opening appears on every admin page. A form submission is another request to a PHP page, so the guard applies to submitted changes too.”

**Do:** Log in as `admin_demo` and open `admin/index.php` directly. Log out, log in as `member_demo`, and request that same address. Show the 403 message. Return to `admin_demo`.

**Checkpoint:** Admin can enter; member and visitor cannot. If admin is still denied, inspect the actual `members.role` value and the database selected in `.env`.

### T02: Personalize one shared menu

**On screen:** `public/nav.php` at T02.

**Say:**

“Now we have a visible improvement. Instead of keeping separate copies of the menu on every page, we include one `nav.php` file. The tutorial provides the full T02 replacement. This block crosses between PHP and HTML, so replace it as a whole and preserve its opening and closing PHP tags.”

**Do:** Apply T02. Point to `$nav_member`, the two permission variables, and the signed-in/signed-out branch.

**Say:**

“If there is no current member, the menu shows Login and Register. If there is a current member, it shows Logout followed by the person's first name.

“My username is `admin_demo`, but my first name is Charlie. The requirement is `Logout, Charlie`, so the code reads `first_name`. It does not hard-code Charlie, and it does not substitute the username.

“The `h` helper escapes a value for HTML output. We use it around the first name and other text coming from the database so that the browser treats that value as text in this location.”

**Do:** Reload as Charlie. Visit Home, Birds, and the admin home. Show that Login and Register are absent and Manage Members is present.

**Say:**

“The admin pages are one directory deeper. They set `admin_nav` before including the shared menu, and the menu uses a `../` prefix for the appropriate links. Notice that the same file works in both places. If Home or Logout breaks only in the admin area, check that prefix and the include path.”

**Do:** Click Logout. The supplied application clears the session and redirects to the home page; there is no extra confirmation page. Log in as Morgan and compare the menu.

**Say:**

“After logout, Login and Register return. As Morgan, I see the member menu and `Logout, Morgan`, but I do not see Manage Members. I will still test the admin URL directly. The absence of the link does not replace the server check we just completed.”

**Pause/check:** “Which function identifies the signed-in account? Which function stops an unauthorized request? Which file displays the name?”

**End of clip:** “The account lookup, permission check, and menu each have a separate job. Next, we will use our familiar Active Record pattern to display the member records.”

---

## Clip 3 — Follow a row into an object and a page

### Demonstrate Sandbox 2

**On screen:** The README for `asgn12_sandbox/02_member_directory/`, followed by its small `Member.php`.

**Say:**

“The second sandbox uses the actual course database, but only reads member information. It contains a small, separate version of the Member class to keep the experiment focused. Do not copy this miniature class over the full Member class in your assignment.

“Unlike the first sandbox, this one needs the application's Composer and database setup. Sign in to the application as your test administrator first, then open the sandbox using the same browser and the same hostname. This sandbox recognizes the same assignment session and checks the actual database role. It does not depend on the assignment's unfinished T03 method.”

**Do:** Open the sandbox directory and one detail page. Open its `find_all()` method.

**Say:**

“This method asks MySQL for rows. PDO returns each row as an associative array. The `from_row` method creates a Member object and copies the values into properties. We append each object to an array, then return the array.

“Back in the page, `foreach` visits one Member object at a time. The table displays properties such as first name, username, and role. The class handles the database work; the page handles the display.

“For the experiment, change the fixed sort order as directed in the sandbox and predict what will move. Save and reload. The records have not changed; the order of the results has.”

**Do:** Briefly demonstrate the documented sorting experiment. Follow a View link and point to `id` in the URL.

**Say:**

“The ID tells the next page which record we want. A malformed ID and a valid number that has no matching record are different cases. Try `id=abc`, then a positive ID that you have confirmed is not in this database. The first receives a 400 response. The missing record receives a 404 response.”

### T03: Complete the real directory method

**On screen:** `asgn12/private/classes/Member.php` at T03, then `public/admin/members.php`.

**Say:**

“Now we return to the assignment. T03 currently returns an empty array. Replace that whole method with the tutorial's completed `find_all` method. This method belongs inside the Member class.

“The directory page is already supplied. It calls `Member::find_all`, stores the result in `members`, and loops over the returned objects. We do not need to rewrite the table to make the records appear.”

**Do:** Apply T03, save, and reload the member directory as admin. Point to ID, full name, username, email, role, and Actions.

**Say:**

“Notice what we never display: the password or password hash. The full application may load a hash into an object for its existing account functions, but the directory does not print it.

“The list query is fixed text. It does not insert a value from a browser request into the SQL. When a query needs an ID or another submitted value, we use a prepared statement and a parameter.”

### T04: Retrieve one member

**On screen:** `public/admin/member.php` at T04.

**Say:**

“The detail page already validates the incoming ID. Its temporary lookup result is null, so it cannot yet display a member. At T04, replace that assignment with the actual lookup.”

```php
$member = Member::find_by_id($id);
```

**Do:** Apply T04. Follow a View link. Test a malformed and a confirmed nonexistent ID as admin.

**Say:**

“`find_by_id` is already used by the working login and session foundation. We are reusing it here. It returns one Member object when the row exists, and null when it does not.

“You may see this shorter expression in the full class.”

```php
return $row ? self::from_row($row) : null;
```

**Say:**

“Read it as: if a row was found, turn that row into a Member and return it; otherwise, return null. For this PDO result, the expanded idea is:”

```php
if ($row !== false) {
    return self::from_row($row);
}

return null;
```

**Say:**

“The question mark and colon are a compact choice between two results. They do not fetch the row; the preceding `fetch` call does that. The sandbox uses the longer form so you can see the decision clearly.”

**Pause/check:** Ask students to trace one member: URL ID → validated number → prepared SELECT → row → Member object → escaped HTML.

**Optional debugger stop:** Break at `find_by_id()`'s `fetch()` line. Inspect the associative array before `from_row()`, then inspect the object returned to the page. Do not expand or display password values while recording.

**End of clip:** “Our read pages now work. In the next clip, we will complete the two methods that create and update accounts.”

---

## Clip 4 — Complete Create and Update

### T05: Create through the protected admin path

**On screen:** `public/admin/new_member.php`, then the T05 method in `Member.php`.

**Say:**

“The Create form and its validation are supplied. Follow the page from the top. It initializes the app and requires an administrator. On a POST request, it checks the form token, reads the fields, and asks the Member object for validation errors.

“If there are errors, the page displays them and preserves the ordinary field values so we can correct the form. It does not redisplay the password. If the values are acceptable, it hashes the new password and calls `create_by_admin`.

“T05 connects that last method to the insertion helper we already have. Replace the temporary method with the tutorial's completed method.”

**Do:** Apply T05. Show the call to `insert_with_role($this->role)` and then the provided insertion helper.

**Say:**

“The insertion helper prepares the SQL and sends field values as parameters. It also accepts only member or admin as a role.

“Public registration has a different entry point: `create`. That method always selects the member role. An ordinary visitor cannot choose admin by adding a field to the public registration form. The administrator path may use the selected role because the page has already checked that the acting account is an administrator.”

**Do:** Create a disposable account, for example first name Taylor, last name Tutorial, username `tutorial_demo`, a distinct test email, and role member. Use a local demonstration password that meets the form's requirements. Verify the row in the directory.

**Say:**

“Creating the new account does not sign me in as that person. I am still Charlie. I will use the new account as test data for Update and Delete.

“The password is hashed once during creation. Login uses `password_verify` to compare a submitted password with the stored hash. We do not create a new hash at login and compare two hash strings.”

**Do:** Attempt another Create with the same email or username. Show the validation message. Correct the value or cancel; do not leave unintended accounts behind.

**Optional debugger stop:** Set a breakpoint inside the POST branch of `new_member.php` and another inside `insert_with_role()`. Submit once and follow page → validation → `set_password()` → `create_by_admin()` → prepared INSERT. Avoid exposing the plaintext password in the debugger.

### T06: Update the selected account

**On screen:** `public/admin/edit_member.php`, then T06 in `Member.php`.

**Say:**

“Update follows a pattern we have used with birds. On the first request, the page loads an existing object and fills the form. On POST, it puts the submitted values into that object, validates them, and calls the update method.

“At T06, replace the temporary method with the tutorial's completed method. Read the SQL before we run it. We update the name, email, username, and role. The WHERE clause selects the object's ID.”

**Do:** Apply T06 and highlight `WHERE id=:id` and its bound value.

**Say:**

“That WHERE clause matters. Our goal is to change this one record. The prepared parameter supplies the selected ID as a value.

“There is no password field on this Update form, and `password_hash` does not appear in this UPDATE statement. Assignment 12 preserves the existing password. We are not building password reset in this lesson.”

**Do:** Change Taylor's first name to `Taylor Updated`, save, and check the directory. Reopen Update and save without changing email or username.

**Say:**

“The duplicate check excludes this member's own ID. Keeping your existing username should be allowed. Using another member's username should not be allowed.”

**Do:** Attempt to use `admin_demo` as Taylor's username. Show the error, then restore the unique value. Change Taylor's role to admin, save, verify, then change it back to member for the later deletion demonstration.

**Say:**

“The acting administrator's ID is passed separately from the account being edited. Those are sometimes different people. The method uses that distinction to prevent me from removing my own administrator role.”

**Do:** Open Charlie's own account. Change the role to member and submit. Show the refusal. Keep the role admin. Change first name to `Charlie Updated`, save, show the greeting, then restore `Charlie`.

**Say:**

“The greeting changed because the next request loaded my current record by ID. We did not have to update a second name value stored in the session. My ID remained the same, so my account stayed signed in.

“The browser form and the server checks are cooperating. The self-protection is enforced in PHP; it is not just an instruction beside the dropdown.”

**Pause/check:** “Which object is the target of the edit? Who is the actor? Why should the unchanged username pass validation? Which SQL field is deliberately absent?”

**End of clip:** “Create and Update now work. The last method is Delete, where the order of the request checks is especially easy to see.”

---

## Clip 5 — Delete carefully, test every role, and submit

### T07: Delete only after confirmation

**On screen:** `public/admin/delete_member.php`, then T07 in `Member.php`.

**Say:**

“Clicking a Delete link should first show which account is selected. A normal page visit is a GET request. That visit must not delete the record.

“The page loads the selected member and displays its ID and username. The confirmation form submits a POST request. Inside that POST branch, the code checks the form token and prevents self-deletion before calling the delete method.

“At T07, replace the temporary method with the completed method from the tutorial.”

**Do:** Apply T07. Highlight the self-delete check, prepared DELETE, bound ID, and affected-row result.

**Say:**

“The method checks that it has a real ID and that the target is not the acting administrator. It sends that ID to a prepared DELETE statement. Its return value tells the calling page whether one row was removed.

“The page redirects after a successful change and stops execution. An unsuccessful operation displays a message. This is why our starter did not claim success when its temporary method returned false.”

**Do:** Click Delete for `tutorial_demo`. Read the visible ID and username aloud. Click Cancel. Confirm the record remains. Open Delete again and refresh before submitting; confirm it still exists. Finally submit the confirmation and show that the row disappears.

**Say:**

“Cancel did not remove anything. Refreshing the confirmation page did not remove anything. The confirmed POST removed the selected disposable account.

“Now I will open Delete for my own administrator account. The page refuses that operation. The PHP method also checks the actor and target IDs, so the protection is not dependent on whether the browser shows a button.”

**Optional debugger stop:** Place a breakpoint on the call to `delete_by_admin()` in the POST branch. A GET visit should not reach that call. The confirmed form submission should reach it only after the earlier checks.

### Explain the supplied form-token check

**On screen:** A hidden `csrf_token` field and `require_valid_csrf()`.

**Say:**

“The starter supplies the form-token helpers. You do not have to design them during this lesson. The server stores a token in the session, includes it with the form, and checks the submitted value before a write. A missing or incorrect token stops the request.

“That check has a different job from authorization. Authorization checks whether this account may perform the action. The token helps protect the form submission. We keep both checks.”

**Do:** For a brief optional demonstration, use the browser's page inspector to remove the hidden token from a disposable account's Create form before submitting. Show the 403 token error and confirm that no account was created. Reload the form to obtain a normal fresh form. Do not remove the token from the PHP source.

### Run the final role matrix

**On screen:** The tutorial's final testing table and the running site.

**Say:**

“I am not finished when the administrator screen works. I need to check all three situations, including the ones where access should be refused.

“First, as a visitor, I can read birds. I see Login and Register. I cannot create, update, or delete birds, and I cannot enter the member area by typing its address.

“Second, as Morgan, I can maintain birds. The menu shows `Logout, Morgan`, and Login and Register are hidden. I still cannot enter the member area directly.

“Third, as Charlie, I can maintain birds and manage other accounts. I see Manage Members and `Logout, Charlie`. I cannot delete my own account or remove my own admin role.”

**Do:** Demonstrate at least one denied direct URL in each restricted role and one permitted operation in each allowed role. Use the existing Bird page names: `bird_new.php`, `bird_edit.php`, and `bird_delete.php`. Record the results in the README testing table.

**Say:**

“Use separate logins rather than judging a role from an old browser tab. After changing a database role, reload a protected page. Our helper retrieves the role from MySQL, so the next permission check uses that current value.

“Also test one invalid ID, one nonexistent ID, and one duplicate username or email. Those tests show that the app can explain a failed request without changing the wrong record.”

### Finish Git, the README, and Moodle

**On screen:** The assignment's Git and submission section, then the student README.

**Say:**

“Work on the required `dev-admin-roles` branch and commit after working checkpoints. When the assignment is complete and tested, merge that branch into main and push main to GitHub. If the branch already exists from earlier work, switch to it instead of trying to create it a second time.

“Your README should explain how to set up the project, what the three roles may do, and what you actually tested. Include the short explanation answers requested by the tutorial. Do not include passwords, the real `.env`, or database credentials.

“Commit the Composer configuration and lock file. The vendor folder is generated by Composer. Follow the deployment instructions for installing or privately uploading those dependencies on your webhost.

“Upload the finished assignment application and test it on the webhost. Keep the sandboxes and instructor material out of that deployment. The local database and the hosted database are separate, so check the hosted account roles and configuration too.”

**Do:** Point to the two required Moodle links: the `asgn12` folder on main and the live public entry page. Confirm that both refer to Assignment 12.

**Say:**

“Submit your GitHub link and your working webhost link in Moodle. Include the requested statement that you tested visitor, member, and admin access. The two sandboxes are practice and are not submitted.

“If a checkpoint still fails, identify that checkpoint and the smallest reproducible problem. For example: ‘I can log in, but a normal member can enter admin slash members dot php.’ That tells us much more than ‘the site doesn't work.’ You can make the needed corrections and resubmit for full credit under our course policy.”

**Final student checkpoint:** Ask the student to explain, without reading every line, how one request travels from initialization to permission check, Member method, database result, and page output.

---

## Instructor reference: useful breakpoint locations

Use a few deliberate stops rather than stepping through every library file.

| Demonstration | First breakpoint | Next place to inspect | What the student should notice |
|---|---|---|---|
| Current identity | `current_member()` before `Member::find_by_id()` | Returned Member object, then `is_admin()` | Session ID identifies the account; the database supplies current role/name |
| One record | `Member::find_by_id()` at the fetch | `from_row()`, then detail page | A row becomes an object; missing row produces null |
| Create | `new_member.php` inside the POST branch | `create_by_admin()`, then `insert_with_role()` | Validation precedes the prepared INSERT |
| Update | `edit_member.php` before `validation_errors($id)` | `update_by_admin($acting_admin_id)` | The target ID and actor ID have distinct purposes |
| Delete | POST call to `delete_by_admin()` | The prepared DELETE and `rowCount()` | GET displays confirmation; authorized, token-checked POST changes data |

Avoid expanding passwords, hashes, real environment settings, or unrelated personal records while screen sharing. Use the disposable demonstration database for debugging.

## Official references for instructor preparation

These explain the PHP and dependency behavior used by the supplied code; students do not need to read all of them before completing the tutorial.

- [PHP sessions: session_start](https://www.php.net/manual/en/function.session-start.php)
- [PHP prepared statements: PDO::prepare](https://www.php.net/manual/en/pdo.prepare.php)
- [PHP password verification: password_verify](https://www.php.net/manual/en/function.password-verify.php)
- [PHP HTML escaping: htmlspecialchars](https://www.php.net/manual/en/function.htmlspecialchars.php)
- [PHP response headers: header](https://www.php.net/manual/en/function.header.php)
- [Composer basic usage](https://getcomposer.org/doc/01-basic-usage.md)
- [phpdotenv documentation](https://github.com/phpdotenv/phpdotenv)
