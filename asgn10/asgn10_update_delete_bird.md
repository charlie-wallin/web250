# WEB 250 - asgn10: Update and Delete a Bird

**Course:** WEB 250 - Database-Driven Websites  
**Points:** 100  
**Due:** As posted in Moodle  
**Starting point:** Your completed **asgn09 - Create a Record** project

## Overview

In **asgn09**, you added the **Create** portion of CRUD to the WNC Birds application. Your `Bird` class already knows how to read records and create a new record with a PDO prepared statement.

In **asgn10**, you will finish CRUD by adding:

- **Update** - edit an existing bird and save the changes;
- **Delete** - display a confirmation page and delete the selected bird only after the user confirms.

Before working on the graded Bird application, you will complete two **tutorial-based Salamander sandbox exercises**. The sandbox is **practice only and is not graded**. Its purpose is to give you a working example you can study, change, and keep as a reference.

The important goal is **transfer**: imitate the Salamander pattern in your Bird application. Do not simply copy and paste code without changing the table, class, properties, filenames, messages, and form fields that belong to Birds.

By the end of asgn10, your bird directory should support all four CRUD operations:

```text
Create  -> bird_new.php
Read    -> birds.php and bird.php
Update  -> bird_edit.php
Delete  -> bird_delete.php
```

---

# 1. Start with the Salamander sandbox

The sandbox continues to use the **`wnc_salamanders` database** from our earlier PDO practice. To avoid changing the earlier `salamanders`, `habitats`, and `salamander_habitat_links` practice tables, this lesson uses a small table named:

```text
crud_salamanders
```

The supplied sandbox starter already includes:

- a working PDO connection;
- a `Salamander` Active Record-style class;
- `find_all()` and `find_by_id()`;
- a working `create()` method;
- a working **Create Salamander** form;
- a table that displays all salamanders.

The starter does **not** contain the finished Update and Delete code. You will add those during the two sandbox exercises below.

### Sandbox folder

```text
salamander_sandbox/
  .gitignore
  README.md
  private/
    db_credentials.example.php
    db_credentials.php          <-- create your own; do not commit
    functions.php
    initialize.php
    classes/
      Database.php
      Salamander.php
  public/
    index.php
    salamanders.php
    salamander_new.php
    salamander_edit.php
    salamander_delete.php
  sql/
    crud_salamanders.sql
```

> **Sandbox grading:** None. The Salamander exercises are optional practice in the sense that they are not submitted for points, but they are strongly recommended because the graded Bird work assumes you understand the flow.

---

# 2. Run the Salamander starter before changing it

1. Import `sql/crud_salamanders.sql` into your existing `wnc_salamanders` database.
2. Copy `private/db_credentials.example.php` to `private/db_credentials.php`.
3. Enter your local MAMP/XAMPP database settings.
4. Open `public/salamanders.php` in the browser.
5. Confirm that the table displays the supplied salamanders.
6. Click **Create Salamander** and create one new record.
7. Return to the table and confirm the new record appears.

Do not continue until the starter works. Update and Delete are much easier to debug when Create and Read are already known to work.

---

# 3. Sandbox Exercise 1 - Update a Salamander (**not graded**)

## Goal

Select one existing Salamander, load its current values into a form, change those values, and run an SQL `UPDATE` using a prepared statement.

The flow is:

```text
salamanders.php
      |
      | click Update?id=...
      v
salamander_edit.php - GET
      |
      | Salamander::find_by_id()
      | existing values fill the form
      v
edit form
      |
      | submit POST
      v
salamander_edit.php - POST
      |
      | copy POST values into object
      | $salamander->update()
      v
PDO prepared UPDATE
      |
      v
redirect to salamanders.php
```

## Step 1 - Add `update()` to `Salamander.php`

Open:

```text
private/classes/Salamander.php
```

Add this instance method:

```php
public function update(): bool
{
    if (self::$database === null) {
        throw new RuntimeException('Call set_database() before update().');
    }

    if ($this->id <= 0) {
        return false;
    }

    $sql = 'UPDATE crud_salamanders
            SET common_name = :common_name,
                scientific_name = :scientific_name,
                family_name = :family_name,
                primary_habitat = :primary_habitat,
                field_note = :field_note
            WHERE id = :id';

    $statement = self::$database->prepare($sql);
    $statement->bindValue(':common_name', $this->common_name, PDO::PARAM_STR);
    $statement->bindValue(':scientific_name', $this->scientific_name, PDO::PARAM_STR);
    $statement->bindValue(':family_name', $this->family_name, PDO::PARAM_STR);
    $statement->bindValue(':primary_habitat', $this->primary_habitat, PDO::PARAM_STR);
    $statement->bindValue(':field_note', $this->field_note, PDO::PARAM_STR);
    $statement->bindValue(':id', $this->id, PDO::PARAM_INT);

    return $statement->execute();
}
```

### What changed from `create()`?

The overall PDO pattern is familiar:

```text
SQL -> prepare() -> bindValue() -> execute()
```

But Update has two important differences:

1. It uses `UPDATE ... SET ...` instead of `INSERT INTO ... VALUES ...`.
2. It must include `WHERE id = :id` so only the selected record is changed.

The ID is not edited by the user. It identifies the row that already exists.

## Step 2 - Add the Update link to the table

In `public/salamanders.php`, add an **Update** link for each row:

```php
<a href="salamander_edit.php?id=<?= (int) $salamander->id ?>">Update</a>
```

The link must use the **actual database ID** from that Salamander object.

## Step 3 - Reuse the Create form pattern

`public/salamander_edit.php` should look familiar because it is intentionally based on `salamander_new.php`.

This is the same idea you used in asgn09 with `bird_new.php`: the form fields are almost the same. The important new step is that Update must first retrieve an existing object.

On a GET request:

```php
$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

$salamander = $id === false || $id === null
    ? null
    : Salamander::find_by_id($id);
```

If a Salamander is found, use its current properties as the form values.

On POST, retrieve the ID from the hidden form field, load the object again, copy the submitted values into it, then call:

```php
$salamander->update();
```

The form needs a hidden ID:

```php
<input type="hidden" name="id" value="<?= (int) $salamander->id ?>">
```

### Why not let the user type the ID?

The ID identifies the row. It is not ordinary editable data. The user should edit the Salamander information, not choose which primary key the row should have.

## Sandbox Update checkpoint

Before moving on:

- [ ] The table displays an Update link for every Salamander.
- [ ] Clicking Update opens the correct Salamander.
- [ ] The form is pre-filled with the current database values.
- [ ] Saving changes runs `Salamander::update()`.
- [ ] The changed values appear in `salamanders.php`.
- [ ] Updating one record does not change the other records.

### Predict before testing

What would happen if the SQL accidentally omitted:

```sql
WHERE id = :id
```

Do not remove it to experiment on real data. Explain the likely result before continuing.

---

# 4. Sandbox Exercise 2 - Delete a Salamander (**not graded**)

## Goal

Display the Salamander's **name and ID**, ask the user to confirm the deletion, and delete only after the confirmation form is submitted.

The flow is:

```text
salamanders.php
      |
      | click Delete?id=...
      v
salamander_delete.php - GET
      |
      | Salamander::find_by_id()
      v
confirmation page
      |
      | Delete Salamander button (POST)
      v
salamander_delete.php - POST
      |
      | $salamander->delete()
      v
PDO prepared DELETE
      |
      v
redirect to salamanders.php
```

## Step 1 - Add `delete()` to `Salamander.php`

Add:

```php
public function delete(): bool
{
    if (self::$database === null) {
        throw new RuntimeException('Call set_database() before delete().');
    }

    if ($this->id <= 0) {
        return false;
    }

    $sql = 'DELETE FROM crud_salamanders WHERE id = :id';

    $statement = self::$database->prepare($sql);
    $statement->bindValue(':id', $this->id, PDO::PARAM_INT);
    $statement->execute();

    if ($statement->rowCount() === 1) {
        $this->id = 0;
        return true;
    }

    return false;
}
```

Delete needs only the ID. We are not rebuilding the entire Salamander record in the SQL statement.

## Step 2 - Add the Delete link to the table

In `salamanders.php`, add:

```php
<a href="salamander_delete.php?id=<?= (int) $salamander->id ?>">Delete</a>
```

This link should **not delete the row immediately**. It only opens the confirmation page.

## Step 3 - Build the confirmation page

On GET, `salamander_delete.php` should retrieve the selected Salamander and display something similar to:

```text
Delete Salamander

ID: 7
Name: Blue Ridge Two-lined Salamander

Are you sure you want to delete this Salamander?

[Delete Salamander]   Cancel
```

The Delete button must submit a **POST** request with the ID in a hidden field.

The Cancel link returns to `salamanders.php` without changing the database.

### Why use POST for the actual delete?

A normal GET link should retrieve/display a resource. It should not immediately perform a destructive action. The first GET displays the confirmation; the POST performs the deletion after the user deliberately submits the form.

## Sandbox Delete checkpoint

Create a temporary Salamander first, then delete that test record.

- [ ] The table has a Delete link for each row.
- [ ] Clicking Delete does **not** immediately delete the row.
- [ ] The confirmation page displays the correct ID and name.
- [ ] Cancel returns to the table and leaves the record unchanged.
- [ ] Confirming Delete removes the selected record.
- [ ] The browser returns to `salamanders.php` after the deletion.
- [ ] Other Salamanders remain unchanged.

---

# 5. What transfers from Salamanders to Birds?

Use the Salamander sandbox as a reference, but translate the responsibilities carefully.

| Salamander sandbox | asgn10 Bird application |
|---|---|
| `Salamander::update()` | `Bird::update()` |
| `Salamander::delete()` | `Bird::delete()` |
| `crud_salamanders` | `birds` |
| `salamander_edit.php` | `bird_edit.php` |
| `salamander_delete.php` | `bird_delete.php` |
| Salamander form fields | all six Bird text fields |
| Salamander ID | Bird ID |

The pattern is similar. The details are not identical.

---

# 6. Graded Assignment - asgn10 Update and Delete a Bird

Start from your **completed asgn09** project. Do not rebuild asgn08 or asgn09 from scratch.

Your completed asgn10 application must keep working Create and Read features and add Update and Delete.

### Target folder

```text
asgn10/
  .gitignore
  README.md
  private/
    db_credentials.example.php
    db_credentials.php          <-- local only; do not commit
    functions.php
    initialize.php
    classes/
      Database.php
      Bird.php
  public/
    index.php
    birds.php
    bird.php
    bird_new.php
    bird_edit.php
    bird_delete.php
```

Do not add a framework or large Active Record base class. Keep this assignment close to the explicit PDO style used in asgn09.

---

# 7. Create the Git branch before beginning asgn10

Continue using your existing WEB 250 Git repository.

From the repository root:

```bash
git status
git switch main
git pull --ff-only origin main
git switch -c dev-update-delete
```

Then create your `asgn10` folder from your working asgn09 project.

Keep `asgn09` intact. Do not rename or overwrite it.

All asgn10 development work should happen on:

```text
dev-update-delete
```

---

# 8. Add `Bird::update()`

Add a public instance method:

```php
public function update(): bool
```

Requirements:

- Use the same PDO connection already stored by `Bird::set_database()`.
- Use an SQL `UPDATE` statement.
- Update all six editable Bird fields:
  - `common_name`
  - `scientific_name`
  - `family_name`
  - `primary_habitat`
  - `seasonal_status`
  - `description`
- Use named placeholders.
- Use `prepare()`.
- Use explicit `bindValue()` calls.
- Bind `id` as `PDO::PARAM_INT`.
- Include `WHERE id = :id`.
- Return whether `execute()` succeeds.
- Do not concatenate submitted values into SQL.

Do **not** change the primary key ID as part of the Update operation.

---

# 9. Build `bird_edit.php`

Use the structure of `bird_new.php` as a model, just as you did in the Salamander sandbox.

### GET request

When the user clicks Update:

```text
bird_edit.php?id=<actual bird id>
```

The page must:

1. validate that the ID is a positive integer;
2. call `Bird::find_by_id()`;
3. display a friendly message for an invalid or missing record;
4. pre-fill the form with the current Bird values.

### POST request

When the user submits the edit form:

1. read the Bird ID from a hidden field;
2. load that Bird with `find_by_id()`;
3. copy the submitted values into the Bird object's properties;
4. require at least `common_name` and `scientific_name` as in asgn09;
5. call `$bird->update()`;
6. redirect to the updated Bird's detail page or the Bird directory.

The public page should **not** contain the SQL `UPDATE` statement.

---

# 10. Add Update links to `birds.php`

Keep the **Create Bird** link above the table.

Add an Update action to every bird row using the actual record ID:

```text
Update
```

The table should now make it easy to reach:

- View details;
- Update;
- Delete.

Do not replace the existing `Bird::find_all()` directory logic.

---

# 11. Add `Bird::delete()`

Add:

```php
public function delete(): bool
```

Requirements:

- require a valid positive object ID;
- use `DELETE FROM birds WHERE id = :id`;
- use a PDO prepared statement;
- bind the ID as an integer;
- execute the statement;
- return `true` only when one Bird row was deleted;
- do not delete a Bird from a GET request.

### A note about bird images

The WNC Birds database already uses cascading foreign keys for rows in `bird_image_links`. Deleting a Bird can remove the matching junction rows automatically. It does **not** mean that the separate `bird_images` rows or JPEG files should be deleted by this assignment.

For your required test, create a temporary Bird in asgn10, update that Bird, and then delete that same test Bird. This keeps the original seed data intact.

---

# 12. Build `bird_delete.php`

The Delete link in `birds.php` should open a confirmation page such as:

```text
bird_delete.php?id=12
```

The page must display at least:

- Bird ID;
- common name;
- a clear confirmation question;
- a **Delete Bird** submit button;
- a **Cancel** link.

The actual deletion must occur only after the user submits the confirmation form with POST.

After a successful deletion, redirect to:

```text
birds.php
```

If the Bird is already gone or the ID is invalid, display a readable message instead of a raw PDO error.

---

# 13. Required CRUD test

Use the application itself to perform this complete test locally:

1. **Create** a temporary Bird using `bird_new.php`.
2. Confirm it appears in `birds.php` and its detail page works.
3. **Update** that temporary Bird with `bird_edit.php`.
4. Confirm the changed values appear in both the directory and detail page.
5. Click **Delete** for that same temporary Bird.
6. Confirm the delete page displays the correct name and ID.
7. Click Cancel once and confirm the Bird still exists.
8. Return to Delete and confirm the deletion.
9. Confirm the Bird no longer appears in the directory.
10. Confirm the other Bird records still work.

This one test walks through all four CRUD operations without sacrificing one of the original seed records.

---

# 14. Git commits while you work

Make meaningful commits on `dev-update-delete`.

Examples:

```bash
git add .
git commit -m "asgn10: add bird update method and edit form"
```

```bash
git add .
git commit -m "asgn10: add delete confirmation workflow"
```

```bash
git add .
git commit -m "asgn10: finish CRUD testing and README"
```

Before every commit, use:

```bash
git status
```

and make sure `private/db_credentials.php` is not being staged.

---

# 15. Update `.gitignore`

Continue ignoring your real database credentials.

At minimum:

```gitignore
private/db_credentials.php
.DS_Store
```

Do not commit passwords or hosted database credentials.

Do not introduce `.env` as part of this assignment. The focus of asgn10 is completing CRUD.

---

# 16. Update `README.md`

Update the asgn10 README with:

- assignment name and purpose;
- the fact that asgn10 completes CRUD;
- the responsibilities of `Bird::update()` and `Bird::delete()`;
- how `bird_edit.php` uses GET to load a Bird and POST to save it;
- how `bird_delete.php` uses GET for confirmation and POST for the actual deletion;
- why `WHERE id = :id` is essential in Update and Delete;
- the `dev-update-delete` branch workflow;
- local run instructions;
- GitHub URL;
- hosted URL.

Keep the README concise and useful. Do not paste the entire assignment into it.

---

# 17. Merge `dev-update-delete` into `main`

After the local application works:

```bash
git status
git push -u origin dev-update-delete
```

Then:

```bash
git switch main
git pull --ff-only origin main
git merge --no-ff dev-update-delete
git push origin main
```

Verify your history:

```bash
git log --oneline --decorate --graph --all
```

Your completed asgn10 code must be visible on `main`. Keep the `dev-update-delete` branch on GitHub so the development workflow can be seen.

---

# 18. Upload asgn10 to your webhost

Upload the completed `asgn10` project to your webhost.

Your hosted credentials may differ from your local MAMP/XAMPP credentials. Maintain the hosted `private/db_credentials.php` privately on the server. Do not commit it to GitHub.

Test the **hosted** application, not just the local version:

- `public/index.php`
- `public/birds.php`
- `public/bird.php`
- `public/bird_new.php`
- `public/bird_edit.php`
- `public/bird_delete.php`
- Create -> Read -> Update -> Delete using a temporary hosted test Bird

Update both navigation locations:

1. your main WEB 250 course index;
2. the asgn10 `public/index.php` page.

Do not break links to earlier assignments.

> **Security note:** These CRUD pages are classroom exercises and do not yet include authentication/authorization. A production administrative site should not expose unrestricted create, update, and delete operations publicly.

---

# 19. Submit in Moodle

In the Moodle assignment comments, submit **both** addresses:

```text
GitHub (main branch): https://github.com/YOUR-USERNAME/YOUR-REPOSITORY/tree/main/asgn10
Webhost:              https://YOUR-DOMAIN/web250/asgn10/public/birds.php
```

The GitHub link must show the completed code on `main`.

The Webhost link must open the live Bird directory.

No screenshot is required.

---

# Final checklist

- [ ] I used my completed asgn09 project as the starting point.
- [ ] I practiced Update with the Salamander sandbox.
- [ ] I practiced confirmation-based Delete with the Salamander sandbox.
- [ ] I created the `dev-update-delete` branch before beginning asgn10 work.
- [ ] Existing Create and Read features still work.
- [ ] `Bird.php` contains `update()`.
- [ ] `update()` uses a prepared statement and `WHERE id = :id`.
- [ ] `bird_edit.php` loads current values and saves edited values.
- [ ] `birds.php` contains Update links using actual Bird IDs.
- [ ] `Bird.php` contains `delete()`.
- [ ] `bird_delete.php` displays the selected Bird's ID and common name.
- [ ] Delete requires confirmation with POST.
- [ ] Cancel leaves the record unchanged.
- [ ] `birds.php` contains Delete links using actual Bird IDs.
- [ ] I completed the Create -> Read -> Update -> Delete test with a temporary Bird.
- [ ] I updated `README.md`.
- [ ] `.gitignore` protects `private/db_credentials.php`.
- [ ] I pushed `dev-update-delete` to GitHub.
- [ ] I merged `dev-update-delete` into `main`.
- [ ] I pushed the completed `main` branch.
- [ ] I uploaded and tested asgn10 on my webhost.
- [ ] I updated the WEB 250 and asgn10 index/navigation pages.
- [ ] I submitted the GitHub and Webhost addresses in Moodle.

---

# Grading rubric - 100 points

| Category | Requirements | Points |
|---|---|---:|
| Bird Update model method | `Bird::update()` uses the shared PDO connection, correct `UPDATE`, named placeholders, explicit binding, `WHERE id = :id`, and no concatenated form values | **25** |
| Update page workflow | `bird_edit.php` validates/loads the Bird, pre-fills the form, processes POST, preserves ID, performs minimal required-field validation, and redirects after success | **20** |
| Bird Delete model method | `Bird::delete()` uses a prepared `DELETE`, binds the ID, and reports whether one row was deleted | **15** |
| Delete confirmation workflow | `bird_delete.php` displays Bird name/ID, GET only confirms, POST performs deletion, Cancel works, and invalid/missing records are handled clearly | **15** |
| Complete CRUD directory | Existing Create/Read still work; Create remains above the table; each row has working View/Update/Delete actions using the actual ID | **10** |
| Git/GitHub | Development occurs on `dev-update-delete`, meaningful commits are used, branch is pushed, then merged into `main` and final `main` is pushed | **5** |
| README and `.gitignore` | README documents the completed CRUD flow and branch process; real credentials remain excluded | **4** |
| Webhost deployment | Complete CRUD works on the live host; WEB 250 and asgn10 navigation/index links are updated | **4** |
| Moodle submission | Correct GitHub and Webhost addresses are submitted | **2** |
| **Total** |  | **100** |

## Resubmission

If you do not earn 100 points on the first submission, you may correct the identified problems and resubmit for full credit.
