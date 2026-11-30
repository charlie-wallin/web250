# WEB-250 asgn11 — Member Class Code Flow

## Screencast Transcript

### Introduction

In this video, I want to walk through the code flow for the new `Member` class that we are using in asgn11.

Up to this point, we have been working mostly with our `Bird` class. We used Active Record methods to retrieve birds from the database, create birds, update them, and delete them.

The `Member` class follows many of those same ideas.

The biggest difference is that members are connected to **authentication**.

Authentication answers the question:

> Who is using our website?

For this assignment, a visitor can still view the bird information without logging in. But if someone wants to create, update, or delete a bird, that person needs to have an account and log in.

We are going to look at several pieces that work together:

```text
Composer
   |
   v
vendor/autoload.php
   |
   v
.env
   |
   v
initialize.php
   |
   +---- Database
   |
   +---- Bird
   |
   +---- Member
            |
            +---- signup.php
            |
            +---- login.php
            |
            +---- sessions
```

Do not think of these as completely separate programs.

They are pieces of one PHP application that work together.

---

# 1. Start with `initialize.php`

Most of our public pages begin with this line:

```php
require_once '../private/initialize.php';
```

For example, both `signup.php` and `login.php` start this way.

That means before PHP does much work on either page, it runs `initialize.php`.

Let's look at the important parts.

```php
session_start();

$project_root = dirname(__DIR__);
$private_path = __DIR__;
```

The first line starts PHP's session system.

```php
session_start();
```

We need sessions because after someone logs in, we need some way to remember that fact when the user moves from one page to another.

HTTP normally treats every request separately.

Without a session, logging in on `login.php` would not automatically tell `bird_edit.php` that the same person had already logged in.

The session gives us a way to store a small amount of information about the logged-in user.

We will come back to that later.

---

# 2. Finding the Project Root

Next we have:

```php
$project_root = dirname(__DIR__);
$private_path = __DIR__;
```

Remember that `initialize.php` is located here:

```text
asgn11_bird_solution/
    private/
        initialize.php
```

Inside `initialize.php`, this:

```php
__DIR__
```

means:

> Give me the directory that contains this PHP file.

So `__DIR__` points to:

```text
asgn11_bird_solution/private
```

Then:

```php
dirname(__DIR__)
```

moves up one directory.

That gives us:

```text
asgn11_bird_solution
```

That is our project root.

This becomes important when we use Composer and our `.env` file.

---

# 3. Composer

Before we go farther into the `Member` class, let's talk about Composer.

## What Is Composer?

Composer is a **dependency manager for PHP**.

A dependency is code written by somebody else that our application depends on.

We could write every piece of functionality ourselves, but that would often mean reinventing code that already exists and has been tested by many other PHP developers.

For asgn11, we are using a package called:

```text
vlucas/phpdotenv
```

PHP dotenv gives us an easy way to read our `.env` file.

Our `.env` contains information such as:

```text
DB_HOST=127.0.0.1
DB_PORT=8889
DB_NAME=wnc_birds
DB_USER=bird_user
DB_PASS=your_password
```

Instead of putting database passwords directly inside PHP files, we can keep them in `.env`.

---

# 4. `composer.json`

In the root of our project, we have:

```text
composer.json
```

Our file is very small:

```json
{
    "require": {
        "vlucas/phpdotenv": "^5.6"
    }
}
```

This tells Composer:

> This application requires the `vlucas/phpdotenv
