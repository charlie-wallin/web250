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

> This application requires the `vlucas/phpdotenv` package.

We originally install it with:

```bash
composer require vlucas/phpdotenv
```

Composer then downloads the package and creates the `vendor` directory.

Our project starts looking something like this:

```text
asgn11_bird_solution/
    .env
    composer.json
    composer.lock
    vendor/
    private/
    public/
```

The `vendor` directory contains PHP libraries that Composer installed for us.

---

# 5. Composer's Autoloader

Back in `initialize.php`, we have:

```php
$autoload = $project_root . '/vendor/autoload.php';
```

That points to:

```text
vendor/autoload.php
```

We then check whether that file exists:

```php
if (!file_exists($autoload)) {
    exit('Composer dependencies are missing. Run: composer install');
}
```

This gives us a much more useful error than allowing PHP to fail later.

Then we run:

```php
require_once $autoload;
```

This is a very important line.

Composer creates `autoload.php` for us.

By loading it, PHP now knows how to locate the classes from the packages Composer installed.

That is why a little later we can write:

```php
Dotenv\Dotenv::createImmutable($project_root);
```

without manually writing something like:

```php
require_once 'some-long-path-to-Dotenv.php';
```

Composer handles that for us.

---

# 6. `composer require` vs. `composer install`

There are two Composer commands you should understand.

The first is:

```bash
composer require vlucas/phpdotenv
```

We normally run `composer require` when we are **adding a new dependency to a project**.

Composer updates:

```text
composer.json
composer.lock
```

and installs the package.

Once the project already contains those files, another developer normally does not need to run `composer require`.

They run:

```bash
composer install
```

Instead.

`composer install` basically says:

> Read this project's Composer files and install the packages this project already requires.

So if you clone an asgn11 project from GitHub, the normal command would be:

```bash
composer install
```

not:

```bash
composer require vlucas/phpdotenv
```

again.

---

# 7. What Goes on GitHub?

We normally commit:

```text
composer.json
composer.lock
```

We normally do **not** commit:

```text
vendor/
.env
```

So our `.gitignore` includes:

```text
.env
/vendor/
```

Why not commit `.env`?

Because it contains information that should remain private, especially database usernames and passwords.

Why not commit `vendor`?

Because Composer can rebuild it for us.

Another developer can clone the repository and run:

```bash
composer install
```

Composer reads the project files and recreates `vendor`.

---

# 8. Loading `.env`

After Composer's autoloader is available, `initialize.php` runs:

```php
$dotenv = Dotenv\Dotenv::createImmutable($project_root);
$dotenv->load();
```

The first line tells Dotenv:

> Look in the root of this project for a `.env` file.

That is why our `.env` belongs here:

```text
asgn11_bird_solution/
    .env
    private/
    public/
```

and not here:

```text
asgn11_bird_solution/
    private/
        .env
```

The second line:

```php
$dotenv->load();
```

reads those values.

Our database code can then access values such as:

```php
$_ENV['DB_HOST']
$_ENV['DB_NAME']
$_ENV['DB_USER']
$_ENV['DB_PASS']
```

So the flow so far is:

```text
initialize.php
     |
     v
Composer autoload.php
     |
     v
phpdotenv
     |
     v
.env
     |
     v
Database credentials available to PHP
```

---

# 9. Loading Our Own Classes

Next, `initialize.php` loads our application files:

```php
require_once $private_path . '/functions.php';
require_once $private_path . '/classes/Database.php';
require_once $private_path . '/classes/Bird.php';
require_once $private_path . '/classes/Member.php';
```

At this point PHP knows about:

```text
Database
Bird
Member
```

But simply loading a class does not create an object.

It only makes the class definition available.

---

# 10. Giving `Member` Its Database Connection

Next we connect to MySQL:

```php
$pdo = Database::connect();
```

That gives us our PDO object.

Then:

```php
Bird::set_database($pdo);
Member::set_database($pdo);
```

This is important.

Both the `Bird` class and the `Member` class use the **same PDO database connection**.

We do not create another connection every time we create a member.

We do not store database passwords in the `Member` class.

Instead, `initialize.php` creates the connection and hands it to the classes that need it.

The flow looks like:

```text
.env
 |
 v
Database::connect()
 |
 v
$pdo
 |
 +------------------+
 |                  |
 v                  v
Bird              Member
```

---

# 11. Inside the `Member` Class

Now let's open:

```text
private/classes/Member.php
```

At the top we have:

```php
private static ?PDO $database = null;
```

This should look familiar from our `Bird` Active Record class.

The `Member` class stores a reference to the database connection.

Initially it is:

```php
null
```

Then `initialize.php` calls:

```php
Member::set_database($pdo);
```

which runs:

```php
public static function set_database(PDO $pdo): void
{
    self::$database = $pdo;
}
```

Now the `Member` class has access to our database.

---

# 12. Member Properties

Next we have:

```php
public int $id = 0;
public string $first_name = '';
public string $last_name = '';
public string $email = '';
public string $username = '';
public string $password_hash = '';
public string $role = 'member';
```

These properties represent one member.

For example:

```php
$member->username
```

is the username for one particular member.

And:

```php
$member->email
```

is that member's email address.

This is very similar to:

```php
$bird->common_name
```

or:

```php
$bird->scientific_name
```

in our `Bird` class.

One database row becomes one PHP object.

---

# 13. The `db()` Helper

Next we have:

```php
private static function db(): PDO
{
    if (self::$database === null) {
        throw new RuntimeException(
            'Member database connection has not been set.'
        );
    }

    return self::$database;
}
```

This is a small helper method.

Rather than repeatedly accessing:

```php
self::$database
```

throughout the class, our methods can use:

```php
self::db()
```

It also gives us a useful error if somebody tries to use the `Member` class before giving it a PDO connection.

For example:

```php
self::db()->prepare($sql);
```

means:

> Get the PDO connection stored by the Member class, and use that connection to prepare this SQL statement.

---

# 14. Static Methods vs. Object Methods

This is one of the most important parts of this lesson.

Look at this method:

```php
public static function find_by_username(string $username): ?Member
```

It is `static`.

We call it like this:

```php
$member = Member::find_by_username($username);
```

Notice that we do not already have a member object.

That makes sense.

We are trying to **find** the member.

We do not have the member yet.

Compare that with:

```php
public function create(): bool
```

There is no `static` keyword.

We use it like this:

```php
$member = new Member();

$member->first_name = $first_name;
$member->last_name = $last_name;

$member->create();
```

Here, we already have a Member object.

We want **that object** to insert itself into the database.

A useful way to think about it is:

```text
Member::find_by_username()
```

means:

> Member class, find me a member.

While:

```text
$member->create()
```

means:

> This particular member object should save itself.

---

# 15. Signup Code Flow

Now let's follow what happens when somebody creates an account.

The browser requests:

```text
signup.php
```

The very first line is:

```php
require_once '../private/initialize.php';
```

So all of this happens first:

```text
Start session
      |
Load Composer
      |
Load .env
      |
Load Database class
      |
Load Bird class
      |
Load Member class
      |
Connect to MySQL
      |
Give PDO to Bird
      |
Give PDO to Member
```

Only after that does `signup.php` continue.

---

# 16. Reading the Signup Form

When the form is submitted, we read values such as:

```php
$first_name = trim((string) ($_POST['first_name'] ?? ''));
$last_name = trim((string) ($_POST['last_name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
```

Then the page validates the data.

For example:

```php
if ($first_name === '') {
    $errors[] = 'First name is required.';
}
```

And:

```php
if (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters.';
}
```

Before creating a member, we also ask the `Member` class whether the username already exists:

```php
Member::username_exists($username)
```

That method runs:

```sql
SELECT COUNT(*)
FROM members
WHERE username = :username
```

We do something similar for email:

```php
Member::email_exists($email)
```

This prevents two accounts from using the same username or email address.

---

# 17. Prepared Statements Again

Notice this code inside `username_exists()`:

```php
$statement = self::db()->prepare(
    'SELECT COUNT(*) FROM members WHERE username = :username'
);

$statement->execute([
    ':username' => $username
]);
```

We are continuing to use prepared statements.

We do **not** write:

```php
"... WHERE username = '$username'"
```

Instead, the SQL contains:

```text
:username
```

and the actual username is supplied separately.

This is the same prepared-statement concept we have used in our Bird code.

---

# 18. Creating the Member Object

If there are no validation errors, `signup.php` creates an object:

```php
$member = new Member();
```

Then we fill its properties:

```php
$member->first_name = $first_name;
$member->last_name = $last_name;
$member->email = $email;
$member->username = $username;
```

Then we reach an especially important line:

```php
$member->password_hash =
    password_hash($password, PASSWORD_DEFAULT);
```

We do **not** store the user's actual password in our database.

Instead, PHP creates a password hash.

If somebody enters:

```text
MySecretPassword
```

we do not save:

```text
MySecretPassword
```

in the database.

We save the hash generated by:

```php
password_hash()
```

This means our `Member` object contains:

```php
$member->password_hash
```

not:

```php
$member->password
```

That distinction is deliberate.

---

# 19. `create()`

Now we call:

```php
$member->create();
```

Inside the `Member` class, that runs an `INSERT`:

```sql
INSERT INTO members
    (first_name, last_name, email,
     username, password_hash, role)
VALUES
    (:first_name, :last_name, :email,
     :username, :password_hash, :role)
```

Then we provide the values:

```php
$statement->execute([
    ':first_name' => $this->first_name,
    ':last_name' => $this->last_name,
    ':email' => $this->email,
    ':username' => $this->username,
    ':password_hash' => $this->password_hash,
    ':role' => 'member',
]);
```

Notice the use of:

```php
$this
```

Here.

That tells us we are working with one particular Member object.

For example:

```php
$this->username
```

means:

> The username stored in this Member object.

Compare that with:

```php
self::db()
```

`self` refers to the class.

`$this` refers to the current object.

---

# 20. Getting the New ID

After MySQL inserts the member, we run:

```php
$this->id = (int) self::db()->lastInsertId();
```

MySQL generates the member's primary key.

Suppose the database created:

```text
id = 7
```

Our PHP object now also knows:

```php
$member->id === 7
```

So the PHP object and the database row correspond to each other.

---

# 21. Signup Flow Summary

The signup process can be summarized like this:

```text
signup.php
    |
    v
Read form
    |
    v
Validate data
    |
    +---- username_exists()
    |
    +---- email_exists()
    |
    v
new Member()
    |
    v
Set properties
    |
    v
password_hash()
    |
    v
$member->create()
    |
    v
INSERT INTO members
    |
    v
Redirect to login.php
```

---

# 22. Login Code Flow

Now let's look at what happens when the user logs in.

The browser requests:

```text
login.php
```

Again, the first important line is:

```php
require_once '../private/initialize.php';
```

So our session, Composer dependencies, `.env`, database connection, and classes are all ready.

The user submits:

```text
username
password
```

Then we call:

```php
$member = Member::find_by_username($username);
```

---

# 23. `find_by_username()`

Inside `Member.php`, the method looks for the database row:

```php
public static function find_by_username(
    string $username
): ?Member
```

The return type:

```php
?Member
```

means:

> This method returns either a Member object or null.

That makes sense.

The username might exist.

Or it might not.

The SQL is:

```sql
SELECT id,
       first_name,
       last_name,
       email,
       username,
       password_hash,
       role
FROM members
WHERE username = :username
LIMIT 1
```

Again, we use a prepared statement.

If a row is found:

```php
$row = $statement->fetch();
```

Then:

```php
return $row ? self::from_row($row) : null;
```

If there is a row, we turn it into a Member object.

Otherwise we return:

```php
null
```

---

# 24. `from_row()`

This is another Active Record idea that should look familiar.

The private method:

```php
private static function from_row(array $row): Member
```

takes one database row and builds a Member object.

For example:

```php
$member = new self();

$member->id = (int) $row['id'];
$member->first_name = (string) ($row['first_name'] ?? '');
$member->last_name = (string) ($row['last_name'] ?? '');
$member->email = (string) ($row['email'] ?? '');
$member->username = (string) ($row['username'] ?? '');
$member->password_hash =
    (string) ($row['password_hash'] ?? '');
$member->role = (string) ($row['role'] ?? 'member');
```

Then:

```php
return $member;
```

We sometimes call this process **hydration**.

A database row:

```text
array
```

becomes:

```text
Member object
```

The flow is:

```text
MySQL row
   |
   v
$row
   |
   v
from_row()
   |
   v
Member object
```

---

# 25. Checking the Password

Back in `login.php`, we now have either:

```php
$member
```

or:

```php
null
```

If a member was found, we run:

```php
password_verify(
    $password,
    $member->password_hash
)
```

Remember that we did not store the original password.

We stored its hash.

So PHP's `password_verify()` checks whether the password the user just entered matches the saved hash.

The important pairing is:

```php
password_hash()
```

during signup,

and:

```php
password_verify()
```

during login.

Think of them as a pair:

```text
SIGNUP                     LOGIN

password                   password
   |                          |
   v                          v
password_hash()         password_verify()
   |                          |
   v                          v
database hash  ------>  compare with hash
```

---

# 26. Logging the Member In

If the password is correct, we call:

```php
log_in_member($member);
```

This function is in:

```text
private/functions.php
```

It stores some member information in the session:

```php
$_SESSION['member_id'] = $member->id;
$_SESSION['username'] = $member->username;
$_SESSION['role'] = $member->role;
```

Now other pages can determine whether somebody is logged in.

Our helper:

```php
is_logged_in()
```

checks:

```php
isset($_SESSION['member_id'])
```

So once `member_id` exists in the session, our application considers the visitor logged in.

---

# 27. Protecting Create, Update, and Delete

On a protected page, we can call:

```php
require_login();
```

That function checks:

```php
if (!is_logged_in()) {
```

If the visitor is not logged in, we send them to:

```text
login.php
```

This gives us a simple separation:

```text
READ BIRDS
    |
    +---- Login not required

CREATE BIRD
    |
    +---- Login required

UPDATE BIRD
    |
    +---- Login required

DELETE BIRD
    |
    +---- Login required
```

That means our Bird CRUD code does not need to be completely rewritten.

We are simply adding authentication around the operations that modify data.

---

# 28. Logging Out

Finally, `logout.php` is very small:

```php
require_once '../private/initialize.php';

log_out_member();

redirect_to('index.php');
```

The `log_out_member()` function clears the session and destroys it.

After that, the browser is redirected back to the home page.

So logout is essentially:

```text
logout.php
    |
    v
Clear session
    |
    v
Destroy session
    |
    v
Redirect home
```

---

# 29. Complete Member Authentication Flow

Let's put everything together.

```text
                    Browser
                       |
                       v
                 initialize.php
                       |
          +------------+-------------+
          |                          |
          v                          v
       Composer                    Session
          |
          v
    vendor/autoload.php
          |
          v
       phpdotenv
          |
          v
         .env
          |
          v
  Database::connect()
          |
          v
         PDO
          |
          v
 Member::set_database()
          |
          v
       Member
       /    \
      /      \
     v        v
 signup.php  login.php
     |          |
     v          v
 validate   find_by_username()
     |          |
     v          v
new Member   from_row()
     |          |
     v          v
password_hash password_verify()
     |          |
     v          v
 create()   session created
     |          |
     v          v
  MySQL      logged in
```

---

# 30. What I Want You to Understand

You do not need to memorize every line of this code.

Instead, concentrate on the responsibilities.

### Composer

Composer manages PHP packages that our project depends on.

```text
composer.json
```

describes the dependency.

```text
composer install
```

installs it.

```text
vendor/autoload.php
```

makes the installed classes available to our PHP application.

---

### `.env`

`.env` stores configuration that should not be hard-coded into our PHP files.

For us, that primarily means database credentials.

We keep `.env` out of GitHub.

---

### `initialize.php`

`initialize.php` prepares the application.

It:

1. Starts the session.
2. Loads Composer.
3. Loads `.env`.
4. Loads our PHP classes and functions.
5. Connects to MySQL.
6. Gives the PDO connection to `Bird`.
7. Gives the same PDO connection to `Member`.

---

### `Member`

The `Member` class represents one row from the `members` table.

It also contains database operations related to members.

Static methods such as:

```php
Member::find_by_username()
Member::username_exists()
Member::email_exists()
```

are useful when we do not yet have a particular Member object.

The instance method:

```php
$member->create()
```

works with a Member object that we have already created.

---

### Signup

Signup follows this flow:

```text
form
 -> validate
 -> check duplicates
 -> new Member
 -> password_hash
 -> create
 -> database
```

---

### Login

Login follows this flow:

```text
username/password
 -> find_by_username
 -> Member object
 -> password_verify
 -> session
 -> logged in
```

---

# 31. Final Connection to Earlier Assignments

The most important thing I want you to notice is that asgn11 is not throwing away everything we have already built.

The `Member` class uses the same kinds of ideas we used with the `Bird` class:

- PDO
- Active Record
- static methods
- object properties
- prepared statements
- database rows converted into objects

We are adding a few new ideas:

- Composer
- `.env`
- password hashing
- password verification
- sessions
- authentication

But our basic application structure is still the same.

That is intentional.

We are building on the code from the previous assignments rather than starting over.

---

# 32. A Few Commands to Remember

To add PHP dotenv to a new project:

```bash
composer require vlucas/phpdotenv
```

To install the dependencies for a project you cloned or downloaded:

```bash
composer install
```

To confirm Composer is available:

```bash
composer --version
```

And remember that these normally belong in GitHub:

```text
composer.json
composer.lock
```

while these normally do not:

```text
.env
vendor/
```

Our `.gitignore` handles that for us.

---

# Closing

When you work on asgn11, follow the flow instead of trying to understand the entire application at once.

Start with:

```text
initialize.php
```

Then follow the PDO connection into:

```text
Member.php
```

Then follow one path at a time:

```text
signup.php
```

or:

```text
login.php
```

If you can explain what happens from the form, through the `Member` class, into MySQL, and back again, you understand the important part of this assignment.