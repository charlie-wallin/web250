# WEB-250 — asgn11

## Members, Login, and Bird Permissions

# Overview

Your WNC Birds application already supports CRUD operations.

In this assignment, you will add users to the site and control who is allowed to perform those CRUD operations.

Before beginning this assignment, work through the **asgn11 Sandbox**.

The sandbox demonstrates the new concepts using Salamanders.

Your job in asgn11 is to apply the same concepts to WNC Birds.

---

# User Types

For this assignment we have two types of site users.

## Visitor

A Visitor has not logged in.

A Visitor can:

```text
READ Bird records
```

A Visitor cannot:

```text
CREATE
UPDATE
DELETE
```

## Member

A Member has registered and logged in.

A Member can:

```text
CREATE
READ
UPDATE
DELETE
```

Bird records.

---

# Permissions

| Action | Visitor | Member |
|---|---:|---:|
| List Birds | ✓ | ✓ |
| View Bird | ✓ | ✓ |
| Create Bird | | ✓ |
| Update Bird | | ✓ |
| Delete Bird | | ✓ |

We will add the **Admin** role in the next assignment.

---

# 1. Begin With Your Existing Bird Application

Do not rebuild the WNC Birds application.

Continue using the application you created in the previous assignments.

The purpose of asgn11 is to **extend the existing application**.

---

# 2. Git Branch

Create a new development branch:

```text
dev-users-login
```

Complete your work on this branch.

Make commits as you reach logical milestones.

For example:

```text
add composer configuration
add environment variables
add member registration
add member login
add authentication
protect bird CRUD
complete asgn11
```

When the assignment is complete:

1. Merge `dev-users-login` into `main`
2. Push `main` to GitHub

---

# 3. Add Composer

Your Bird project will now use Composer.

Install:

```text
vlucas/phpdotenv
```

using:

```bash
composer require vlucas/phpdotenv
```

Your project should contain:

```text
composer.json
composer.lock
```

Do not install Faker in the Bird application.

Faker was only used to demonstrate how Composer works.

---

# 4. Add Environment Variables

Create:

```text
.env
```

Move your database configuration into environment variables.

For example:

```text
DB_HOST=
DB_NAME=
DB_USER=
DB_PASS=
DB_PORT=
```

Use your real values in `.env`.

---

# 5. Update `.gitignore`

Your repository must not contain your actual database credentials.

At minimum:

```text
.env
/vendor/
```

should be ignored.

Do commit:

```text
composer.json
composer.lock
.env.example
```

---

# 6. Create `.env.example`

Create:

```text
.env.example
```

It should show which values the application requires without containing your real credentials.

For example:

```text
DB_HOST=
DB_NAME=
DB_USER=
DB_PASS=
DB_PORT=
```

---

# 7. Create the Members Table

Add a `members` table to the WNC Birds database.

It should contain at least:

```text
id
first_name
last_name
email
username
password_hash
role
created_at
```

You may use the SQL from the Sandbox as your starting point.

For this assignment, every person who registers becomes:

```text
member
```

Do not allow users to select their own role.

---

# 8. Create a Member Class

Create a `Member` class following the organizational approach you have already used with Bird.

It should support the operations needed for:

- registration
- locating a Member by username
- retrieving Member information

Do not attempt to build full Member CRUD yet.

We will do that when we add the Admin role.

---

# 9. Registration

Create:

```text
register.php
```

The form should contain:

```text
First Name
Last Name
Email
Username
Password
Confirm Password
```

Perform reasonable validation.

At minimum:

```text
[ ] Required fields are present
[ ] Email is valid
[ ] Username is not already used
[ ] Email is not already used
[ ] Password is at least 8 characters
[ ] Password and confirmation match
```

Use:

```php
password_hash()
```

before storing the password.

Never store the original password.

---

# 10. Login

Create:

```text
login.php
```

The form should ask for:

```text
Username
Password
```

Locate the Member using the username.

Use:

```php
password_verify()
```

to determine whether the entered password matches the saved password hash.

After successful authentication, create a PHP session.

Store useful information such as:

```text
member_id
username
role
```

Do not store the password in the session.

---

# 11. Logout

Create:

```text
logout.php
```

Logging out should:

1. Remove the Member's session information
2. Return the application to Visitor privileges
3. Redirect to a public Bird page

---

# 12. Authentication Functions

Create helper functions for determining whether someone is logged in.

Your code should include the equivalent of:

```text
is_logged_in()
require_login()
```

You may use the Sandbox implementation as a model.

---

# 13. Update Navigation

When nobody is logged in, navigation should include something similar to:

```text
Birds
Register
Login
```

When a Member is logged in:

```text
Birds
Logged in as username
Logout
```

You may change the exact wording and layout.

---

# 14. Protect Bird CRUD

Visitors should continue to see Bird information.

Visitors should not see controls for:

```text
Create
Update
Delete
```

Members should see them.

However:

> Hiding a link is not authentication.

Your actual PHP Create, Update, and Delete pages must also verify that the user is logged in.

Protect the pages themselves.

---

# 15. Test Direct URLs

Log out.

Manually enter the URL for your Create Bird page.

For example:

```text
http://localhost:55000/web250/asgn11/public/new_bird.php
```

You should not be allowed to use it.

Try the same thing with:

```text
Update
Delete
```

Then log in.

Verify that the same functionality is now available.

---

# 16. Local Testing

Test the complete workflow.

## Visitor

```text
[ ] Can list Birds
[ ] Can view one Bird
[ ] Can register
[ ] Can log in
[ ] Cannot create a Bird
[ ] Cannot update a Bird
[ ] Cannot delete a Bird
```

## Member

```text
[ ] Can log in
[ ] Can create a Bird
[ ] Can read Bird data
[ ] Can update a Bird
[ ] Can delete a Bird
[ ] Can log out
```

---

# 17. Upload to Your Webhost

Upload the completed application to your webhost.

Your webhost will probably use different database credentials than your local computer.

Create the appropriate `.env` file on your webhost.

Do not place that `.env` file in GitHub.

If Composer is unavailable on your webhost, you may upload your locally generated:

```text
vendor/
```

directory to the webhost.

The fact that `vendor/` is ignored by Git does not prevent you from uploading it to your webhost.

---

# 18. README

Update:

```text
README.md
```

Include:

```text
WEB-250 asgn11
Members, Login, and Bird Permissions
```

Briefly explain:

- what the application does
- the difference between Visitor and Member
- how Composer is being used
- why `.env` is not stored in GitHub
- how passwords are protected
- the name of your development branch

---

# Suggested Structure

Your exact filenames may be slightly different.

Do not rename working files simply to match this example.

A possible structure is:

```text
asgn11/
│
├── private/
│   ├── classes/
│   │   ├── Bird.php
│   │   ├── Database.php
│   │   └── Member.php
│   │
│   ├── functions/
│   │   └── auth_functions.php
│   │
│   └── initialize.php
│
├── public/
│   ├── birds.php
│   ├── bird.php
│   ├── new_bird.php
│   ├── update_bird.php
│   ├── delete_bird.php
│   ├── register.php
│   ├── login.php
│   └── logout.php
│
├── .env
├── .env.example
├── .gitignore
├── composer.json
├── composer.lock
└── README.md
```

The `vendor/` directory will also exist locally but should be ignored by Git.

---

# Final GitHub Check

Before submitting, look at your GitHub repository.

Verify:

```text
[ ] composer.json is present
[ ] composer.lock is present
[ ] .env.example is present
[ ] .env is NOT present
[ ] vendor/ is NOT present
[ ] README is updated
[ ] dev-users-login was used
[ ] completed assignment is merged into main
```

If you can see your database password on GitHub, stop and correct the problem before submitting.

---

# What to Submit in Moodle

Submit two URLs.

## GitHub

Example:

```text
https://github.com/username/web250/tree/main/asgn11
```

## Webhost

Example:

```text
https://example.com/web250/asgn11/public/birds.php
```

Test both URLs before submitting.

---

# Rubric — 100 Points

## Composer and Environment Configuration — 15 Points

- Composer is configured correctly — 4
- `vlucas/phpdotenv` is used — 3
- Database configuration comes from `.env` — 4
- `.env` is protected and `.env.example` is included — 4

## Member Registration — 20 Points

- Members table is correctly created — 5
- Registration form works — 5
- Reasonable validation is present — 4
- `password_hash()` is used — 4
- New accounts automatically receive the Member role — 2

## Login, Sessions, and Logout — 20 Points

- Login works — 6
- `password_verify()` is used — 4
- Session identifies the logged-in Member — 5
- Logout correctly ends the session — 5

## Bird Permissions — 25 Points

- Visitors can read Bird data — 5
- Visitors cannot Create Birds — 5
- Visitors cannot Update Birds — 5
- Visitors cannot Delete Birds — 5
- Actual PHP pages are protected, not just navigation links — 5

## Code Organization and Security — 10 Points

- Authentication code is reasonably organized — 3
- Prepared statements continue to be used — 2
- Output is safely displayed — 2
- Passwords and credentials are not exposed — 3

## Git, GitHub, README, and Webhost — 10 Points

- `dev-users-login` branch is used — 2
- Branch is merged into `main` — 2
- GitHub repository is current — 2
- README is updated — 2
- Application works on the webhost — 2

# Total — 100 Points

---

# Looking Ahead

In **asgn12**, we will add:

```text
Admin
```

An Admin will have all of the privileges of a Member plus the ability to manage the Members who register for the site.

For asgn11, concentrate on getting this transition working reliably:

```text
Visitor
   |
   | Register / Login
   v
Member
   |
   | Logout
   v
Visitor
```