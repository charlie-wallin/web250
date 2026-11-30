# WEB-250 Assignment 12 - Instructor Screencast Transcript

**Topic:** Personalized navigation, role-based authorization, and administrator CRUD  
**Suggested length:** 30-35 minutes including the demonstrations  
**Project:** `asgn12_bird_solution`, continuing the working Assignment 11 application  
**Teaching style:** Demonstrate the flow, pause at breakpoints, and have students predict results before clicking

> Instructor preparation (not read aloud): Run `composer install` in the solution root, create a local `.env` from `.env.example`, and confirm the existing WNC Birds database matches your Bird and Member classes. Have an ordinary member whose first name is `Charlie` and whose username is `charlie_demo`, plus a separate administrator account. To create an initial test admin, register the account normally and change only that account's role to `admin` in phpMyAdmin. Never display real passwords or database credentials during recording. The provided solution is a reference implementation; verify it with your local MySQL before recording.

---

## 1. Introduce the goals (about 2 minutes)

**On screen:** Open the bird directory with the user logged out.

**Say:**

"Welcome back to WEB-250. In Assignment 11, we added a Member class, Composer, an environment file, registration, and login. Now we have enough information to answer the first question: who is visiting our site?

"Assignment 12 is about the second question: what may that person do? We call that authorization. A visitor can view birds. A member can view birds and create, update, or delete them. An administrator can do everything a member can do, plus create, view, update, and delete member accounts.

"We are also making the site feel more personal. Instead of seeing Login and Register after I sign in, I want to see a Logout link and my first name. If my first name is Charlie, the menu should say `Logout, Charlie`. We are going to do this once in a shared `nav.php` file, not copy it into every page.

"We're keeping PDO, Active Record, the existing public and private folders, and plain HTML. No CSS or large MVC refactor today."

**Show:** The `private/classes/` folder, `private/functions.php`, `public/nav.php`, and new `public/admin/` folder.

---

## 2. Demonstrate the three menus (about 3 minutes)

**On screen:** First show the site logged out. Then log in as Charlie (member). Finally sign in as a test administrator.

**Say:**

"As a visitor, I see `Home | Birds | Login | Register`. Notice that I can read the bird directory, but there is no Create Bird link and no Admin link.

"Now I'll log in with the username `charlie_demo`. Look at the menu. It now shows `Home | Birds | Create Bird | Logout, Charlie`. There's no Login or Register link. More importantly, it displays Charlie, the first name, rather than `charlie_demo`, the username.

"An administrator sees the same personal greeting, plus an extra `Manage Members` link. The administrator is still a member for the purpose of maintaining bird records."

**Pause and ask:** "What should happen to the menu if I log out? What should happen if I change Charlie's first name to Charles in the database?"

**Demonstrate:** Log out and confirm Login/Register return. Log back in and then refresh a different bird page to show the greeting is shared.

---

## 3. Trace login to the personal greeting (about 5 minutes)

**On screen:** In VS Code, open `public/login.php`, `private/functions.php`, `private/classes/Member.php`, and finally `public/nav.php`.

**Say:**

"Let's follow the actual code. The visitor submits the login form. In `login.php`, we use `Member::find_by_username()` to locate the account. We never compare a plain password to a plain password in the database. We use `password_verify()` against the stored hash.

"After a successful password check, we call `log_in()` and redirect to the bird directory. Look at what we store in the session: only the numeric member ID. We don't store a permanent copy of the person's first name or role."

**Show:**

```php
function log_in(Member $member): void
{
    session_regenerate_id(true);
    $_SESSION['member_id'] = (int) $member->id;
}
```

**Say:**

"Now we come to `current_member()`. It reads the member ID from the session, makes sure it's a positive integer, and asks the Member class for the current database record."

**Show:**

```php
function current_member(): ?Member
{
    $id = filter_var($_SESSION['member_id'] ?? null, FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]);
    if ($id === false || $id === null) {
        return null;
    }
    return Member::find_by_id((int) $id);
}
```

**Say:**

"This is an important choice: the session identifies the account, but the database supplies the current name and role. If I update a person's first name or role, the next request uses the new value. Also notice that `current_member()` does NOT call `is_logged_in()`; in our code, `is_logged_in()` calls `current_member()`. Calling each other would create a recursive loop.

"Now open the shared navigation. It calls `current_member()` once and decides which links to show. When it finds a Member object, it prints a Logout link, a comma, and the escaped first name. Otherwise it prints Login and Register."

**Show:**

```php
$nav_member = current_member();

if ($nav_member !== null) {
    // In the PHP/HTML section below: Logout, followed by first name.
    print h($nav_member->first_name);
} else {
    // Show Login and Register to visitors.
}
```

**On screen:** Highlight the actual `nav.php` HTML, especially:

```php
| <a href="<?php print $prefix; ?>logout.php">Logout</a>, <?php print h($nav_member->first_name); ?>
```

**Say:**

"The helper `h()` calls `htmlspecialchars()`. We use it because even a first name came from a database and must be escaped before placing it inside HTML.

"One more small detail: pages inside `public/admin/` sit one folder deeper than `birds.php`. Their navigation links use a `../` prefix, set with `$admin_nav = true`, so clicking Home or Logout still goes to the right place."

**Suggested breakpoints:** `login.php` at `log_in($member)`, `functions.php` inside `current_member()`, `Member.php` inside `find_by_id()`, and the `$nav_member = current_member()` line of `nav.php`. Inspect `$_SESSION['member_id']` and `$nav_member->first_name`.

---

## 4. Authentication is not authorization (about 4 minutes)

**On screen:** Show `private/functions.php` and then `public/admin/members.php`.

**Say:**

"We now know who is logged in, but we still have to decide what pages they can use. Look at `is_member()` and `is_admin()`. The first accepts either `member` or `admin`; the second requires the role to be exactly `admin`.

"These functions return true or false. They're useful for controlling links, but they do not stop somebody from typing an address directly into the browser.

"The guard functions do stop the request. `require_member()` protects Bird Create, Update, and Delete. `require_admin()` protects every member-management page. When authorization fails, the server responds with 403 and ends the request."

**Show:**

```php
function require_admin(): void
{
    if (!is_admin()) {
        http_response_code(403);
        exit('<h1>403 - Administrator access required</h1>');
    }
}
```

**Say:**

"Notice the first two statements in `public/admin/members.php`: load initialization and then call `require_admin()`. This happens before loading the member list and before printing HTML. We repeat that guard in every Admin page, including pages that process POST requests."

**Demonstrate:** While logged out, type the full `admin/members.php` URL. Get 403. Repeat as a regular member. Then log in as an admin; it should work. Also try `bird_new.php` while logged out and as a member.

**Ask:** "Which is more important: hiding Manage Members or putting `require_admin()` on the page? Why?"

**Connect to Sandbox 1:** This is exactly what the first optional sandbox asks students to predict, experiment with, and test. It is not submitted for points.

---

## 5. Expand the Member Active Record (about 4 minutes)

**On screen:** Open `private/classes/Member.php` and highlight `find_all()`, `find_by_id()`, and `from_row()`.

**Say:**

"We're going to reuse an approach we already know from our Bird class. The Member Active Record is responsible for the SQL related to members. The Admin pages request data through methods like `Member::find_all()` or `Member::find_by_id()`, rather than writing their own SQL in every page.

"`find_all()` retrieves the rows, and a `while` loop converts each row to a Member object with `from_row()`. We call that process hydration. The end result is an array of Member objects that we can loop through in the HTML table.

"For `find_by_id()`, the ID comes from a URL, so we use a prepared statement with `:id`, bind the integer, execute, and hydrate the single row."

**Show:**

```php
$statement = self::$database->prepare($sql);
$statement->bindValue(':id', $id, PDO::PARAM_INT);
$statement->execute();
```

**Demonstrate:** On the member directory, click View on one account; compare `member.php?id=abc` (400) and `member.php?id=999999` (404).

**Say:**

"Although Member objects contain a password hash for authentication, we never show that property in member tables or detail pages. The public pages should display only ordinary member information such as name, username, email, and role."

**Connect to Sandbox 2:** The second optional sandbox stops at listing and viewing member records. Students can study that working example before building independent Create, Update, and Delete operations.

---

## 6. Create a member as an administrator (about 5 minutes)

**On screen:** Show `public/signup.php`, `Member::create()`, `public/admin/new_member.php`, and `Member::create_by_admin()`.

**Say:**

"We have two different kinds of account creation, and we must not confuse them. Public registration always creates a regular member. Someone should not be able to add `role=admin` to a form submission and become an administrator.

"Our `Member::create()` method deliberately forces the role to `member`, even if a different role was set earlier. The Admin page calls `require_admin()` first and uses a separate method called `create_by_admin()`. That page can offer member or admin roles, but we still validate the role against a list of allowed values on the server."

**Show:**

```php
public function create(): bool
{
    $this->role = 'member';
    return $this->insert_with_role('member');
}
```

**Say:**

"The Create Member form asks for a first name, last name, email, username, password, and role. We check required fields, duplicate username and email, and password length. When the data is valid, `set_password()` applies `password_hash()` once. A prepared INSERT saves the hash, not the original password.

"We also include a CSRF token in the form and validate it on POST before inserting anything. That token helps protect users against unwanted form submissions from another website."

**Demonstrate:** Create a test member named `Demo Student`, role `member`. Open the directory and verify the new account appears. If useful, demonstrate creating an additional test administrator (never by public signup).

**Suggested breakpoints:** `new_member.php` at `require_valid_csrf()`, at `$member->validation_errors()`, and at `$member->create_by_admin()`; then step into the Member INSERT method.

---

## 7. Update a member and watch the greeting change (about 4 minutes)

**On screen:** Open `public/admin/edit_member.php` and `Member::update_by_admin()`.

**Say:**

"Now let's update an account. The page loads the member with `find_by_id()`, displays the current values in a form, and validates the new values on POST. There's a detail worth noticing here: when checking for duplicate email or username, we exclude the ID we're editing. Otherwise, the existing username could incorrectly be flagged as a duplicate of itself.

"We also leave `password_hash` out of the UPDATE statement. This assignment is not adding a password-reset feature, so editing someone's name or role should never make their existing password stop working.

"An administrator may not remove their own admin role. We're teaching a simple safeguard against locking yourself out of the Admin area."

**Demonstrate:** Edit the currently signed-in administrator's own first name from `Charlie` to `Charles`. Save, then show the navigation on `members.php`: it now says `Logout, Charles`. No change to the session ID was needed because we look up the name from MySQL on each request. Restore the demo name if desired. Then update a different member's role from member to admin.

**Say:**

"This is the reason we looked up the Member object from the session ID rather than keeping a permanent greeting in the session. The next page request sees the new database value."

**Suggested breakpoint:** Pause inside `Member::update_by_admin()` immediately before `execute()`. Inspect the SQL and confirm there is no `password_hash` in the UPDATE.

---

## 8. Delete a member safely (about 3 minutes)

**On screen:** Open `public/admin/delete_member.php`.

**Say:**

"Delete follows the same pattern as our Bird Delete assignment. The first request is GET, which only displays a confirmation page with the person's username and ID. It does not remove anything.

"The browser sends POST only when I choose the Delete button. Before deleting, the page checks that I'm still an admin, checks the CSRF token, and refuses if I'm trying to delete my own account. The Member method uses a prepared DELETE statement."

**Demonstrate:** Open the confirmation page and then Cancel. Verify the account still exists. Repeat and confirm deletion of a disposable test account. Try to access Delete for the signed-in administrator and show that no deletion button is offered.

**Say:**

"This confirms that permission checks, confirmation, and database operations are all separate steps. We don't delete anything just because someone visited a URL."

---

## 9. Review the full test and Git workflow (about 3 minutes)

**On screen:** Use the following short live test plan, ideally with two browser profiles or logout/login between conditions.

**Say:**

"Before submitting, test in all three states. As a visitor, confirm you can read birds, see Login and Register, and cannot enter a protected page even by typing the URL. As a member, confirm the menu says `Logout, FirstName`, includes Create Bird, and does not include Manage Members. As an admin, confirm the additional link appears and the member directory is accessible.

"Also test invalid IDs, duplicate usernames and emails, form validation, and a missing or changed CSRF token. Make sure updating a member does not erase the password hash. Finally, confirm an admin cannot delete or demote themselves."

**Show:** `.env.example`, `.gitignore`, and `README.md`.

**Say:**

"Create the `dev-admin-roles` branch, commit as you work, merge it into `main`, and push it to GitHub. Update your README to describe roles and how you tested them. `.env` contains local credentials and must never be committed. `vendor/` is installed using Composer, so follow our deployment instructions for your host. Test your site on the webhost, not only in MAMP or XAMPP, then submit both GitHub and webhost links to Moodle.

"And remember: the two sandbox exercises are optional and ungraded. They are there to give you a working example and confidence before building the graded application."

---

## 10. Close (about 1 minute)

**Say:**

"We've done three connected things today. We made the interface recognize the person who is signed in, we enforced permissions on the server, and we reused the Active Record pattern to manage another database table.

"If you can explain the route from `login.php`, through `$_SESSION['member_id']`, to `current_member()`, `nav.php`, and `require_admin()`, you understand the central idea in Assignment 12. In our next assignment, we'll build on these same foundations instead of starting from scratch."

---

# Instructor-only recording checklist

1. Run `composer install` in `asgn12_bird_solution/` and copy `.env.example` to `.env` in the same folder; do not commit `.env`.
2. Confirm the MySQL `members` table includes `first_name`, `last_name`, `username`, `email`, `password_hash`, and `role`.
3. Check the Bird columns against the class before using the reference application; preserve your already-working Bird version if the schema differs.
4. Create disposable test accounts. A regular member named Charlie should have a **different** username, such as `charlie_demo`.
5. Run local PHP at the project root: `php -S localhost:55000 -t public`; visit `http://localhost:55000/index.php`.
6. Sign out: confirm `Login | Register`, public bird reading, and 403 on direct Admin URL.
7. Sign in as member: confirm `Logout, Charlie`, no Login/Register, no Admin link, and Bird CRUD access.
8. Sign in as admin: confirm `Manage Members`, `Logout, FirstName`, and CRUD of other member accounts.
9. Update signed-in admin's first name; confirm the greeting changes on the next request without re-login.
10. Test self-demotion/self-delete refusal, invalid member IDs, and no deletion on GET.
11. Verify errors are handled, no password hashes are printed, and CSRF is enforced on POST.
12. Repeat key steps on the webhost and do not show real secrets in the recording.

## Suggested debugger breakpoint sequence

| Order | File | Break at | What students should inspect |
|---|---|---|---|
| 1 | `public/login.php` | `log_in($member)` | Validated Member object and its ID |
| 2 | `private/functions.php` | `$_SESSION['member_id'] = ...` | What the session stores |
| 3 | `private/functions.php` | `return Member::find_by_id(...)` | Numeric member ID being looked up |
| 4 | `private/classes/Member.php` | `from_row()` | PDO array becoming a Member object |
| 5 | `public/nav.php` | `$nav_member = current_member()` | First name and role driving the menu |
| 6 | `private/functions.php` | `if (!is_admin())` | Page protection, not merely link hiding |
| 7 | `public/admin/new_member.php` | `$member->create_by_admin()` | Validation, role, and hashed password |
| 8 | `public/admin/edit_member.php` | `$member->update_by_admin(...)` | Changed name and untouched password hash |
| 9 | `public/admin/delete_member.php` | `require_valid_csrf()` | Why a POST can be refused |

**Important distinction:** The code package has been checked for PHP syntax and tested with an in-memory PDO stand-in. Those tests do not replace your real MAMP/XAMPP and MySQL browser walkthrough.
