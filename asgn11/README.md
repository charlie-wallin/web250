# WEB-250 asgn10 Bird Solution

Instructor reference solution for **Update and Delete a Bird**.

This solution extends the asgn09 Active Record/Create work without introducing a larger refactor.

## Main additions

- `Bird::update()`
- `Bird::delete()`
- `public/bird_edit.php`
- `public/bird_delete.php`
- Update and Delete links in `public/birds.php`

## Delete flow

1. `birds.php` links to `bird_delete.php?id=<id>`.
2. A GET request loads the selected Bird and displays its ID/name.
3. Nothing is deleted yet.
4. The confirmation form submits the same ID with POST.
5. The page loads the Bird again and calls `$bird->delete()`.
6. A success message is displayed and the user can return to the directory.

## Update flow

1. `birds.php` links to `bird_edit.php?id=<id>`.
2. A GET request loads the Bird and pre-fills the form.
3. The form posts the ID plus the edited values.
4. The page reloads the Bird, assigns the submitted values, and calls `$bird->update()`.
5. On success, the browser redirects to the Bird detail page.

## Credentials

Copy:

```text
private/db_credentials.php.example
```

to:

```text
private/db_credentials.php
```

and enter the correct local database values. The real credentials file is ignored by Git.

## Suggested Git workflow for the assignment

```bash
git switch main
git pull --ff-only origin main
git switch -c dev-update-delete

# make meaningful commits while working

git push -u origin dev-update-delete
git switch main
git merge --no-ff dev-update-delete
git push origin main
```

## CRUD test

For a clean demonstration, create one temporary Bird and use that same record to test the complete flow:

1. Create
2. Read
3. Update
4. Delete

That avoids changing or deleting one of the original seed records.
