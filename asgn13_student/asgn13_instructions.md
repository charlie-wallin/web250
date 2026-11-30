# WEB 250 — Assignment 13: Using a Web API
## Add iNaturalist photographs to the WNC Birds application

**Points:** 100 | **Due:** See Moodle | **Prerequisite:** Assignment 12 or the supplied completed foundation  
**Tools:** Existing MAMP/XAMPP, PHP 8.1+, MySQL/MariaDB, VS Code, Composer, Git/GitHub  
**Format:** Plain HTML; no CSS, new framework, API key, paid service, or database redesign  
**Practice:** Two optional, ungraded sandboxes; do not submit them.

## 1. Introduction — Your website can talk to another website

So far, your website has retrieved data from a MySQL database that you control. You have used PHP classes, prepared statements, Active Record, sessions and roles to build a working application. In this assignment, your website will also retrieve information from a service that another organization maintains.

An **API (Application Programming Interface)** defines how software can communicate with other software. A web API uses HTTP. Instead of receiving a human-readable HTML page, your program can ask for structured data such as **JSON (JavaScript Object Notation)**.

Our service is [iNaturalist](https://www.inaturalist.org/), a community biodiversity platform. Its public observations endpoint allows a small, read-only request for photographs of a species. You do not need an iNaturalist account or key for this exercise. You will not send login information or write to the iNaturalist database.

### Your finished product

Open the Birds directory and click View next to an existing bird. You will still see its scientific name, family, habitat, seasonal status and description from **your database**. Under those fields, you will see an eligible photograph from iNaturalist with the photographer's credit, license code, and source link. If there is no appropriate photo, or if the external API fails, the page will still show the bird details. The bird list, login and permissions remain unchanged.

| Visitor | Member | Administrator |
|---|---|---|
| View birds and photos | View birds and photos; CRUD birds | Member permissions plus member administration |

A photograph is a read-only enhancement. It is not a reason to change who can edit a record. Your local `birds` and `members` tables do not need any new columns.

### Learning goals

By the end, you can:

- Explain the difference between a database query and a web API request.
- Identify an endpoint, HTTP GET, query string, status code, and JSON response.
- Use `http_build_query()` to safely encode a species name and `json_decode()` to turn JSON into PHP arrays.
- Trace a nested array of observations and photographs; choose an exact species and an appropriately licensed photo.
- Explain how an API service class separates HTTP/JSON work from Active Record and HTML.
- Explain why caching and failure handling matter to a public website.

### Code flow (keep this in mind while working)

```text
Browser: bird.php?id=...     (existing URL)
            |
            v
Bird::find_by_id($id) -----> MySQL (local bird record)
            |
            v
BirdImageAPI::find_photo($bird->scientific_name)
            |
            +-----> PhotoCache: fresh metadata? ---- yes ---> return cached result
            |
            no
            v
JsonHttpClient::get(encoded URL) --> iNaturalist observations API
            |                              |
            <---------- JSON --------------+
            v
select_photo(): exact taxon, license, credit, URL
            |
            v
cache result --> bird.php prints HTML and the browser loads the image
```

The page does not download an entire image database. PHP gets a small JSON response containing an image URL. The browser makes a separate request for the image itself. The API does not replace PDO or MySQL.

## 2. Setup and starting checkpoint

Use the supplied `web250_asgn13_student.zip`. The `asgn13` folder is a common working foundation based on the completed asgn12 tutorial. Even if your earlier project was unfinished, you can use this starting point. Keep your old assignment intact; do not copy these new files over asgn12. If your personal asgn12 has different column names or custom features, talk with your instructor before mixing versions.

Save or commit your existing work. From the **web250 repository root**:

```bash
git status
git switch main
git switch -c dev-bird-api
```

If the branch already exists, use `git switch dev-bird-api`. Do not discard earlier work. Extract the two folders from the ZIP into the same `web250` folder:

```text
web250/
├── asgn12/                     (keep your previous assignment)
├── asgn13/                     (graded application)
│   ├── .env.example
│   ├── composer.json
│   ├── composer.lock
│   ├── private/
│   │   ├── initialize.php
│   │   ├── classes/
│   │   │   ├── Bird.php
│   │   │   ├── Member.php
│   │   │   ├── Database.php
│   │   │   ├── JsonHttpClient.php   (provided)
│   │   │   ├── PhotoCache.php       (provided)
│   │   │   └── BirdImageAPI.php     (A01, A02)
│   │   └── photo_cache/            (runtime metadata; not committed)
│   └── public/
│       ├── birds.php
│       ├── bird.php                (A03, A04)
│       ├── nav.php
│       └── admin/ ...
└── asgn13_sandbox/
    ├── 01_first_api/
    ├── 02_salamander_api/
    ├── fixtures/
    ├── shared/
    └── check_bird_api.php
```

1. Start Apache and MySQL in MAMP or XAMPP. Typically your folder is under `/Applications/MAMP/htdocs/web250` on macOS or `C:\xampp\htdocs\web250` on Windows. Use your actual course location and port. Our examples use 55000.
2. Open `asgn13` in VS Code. In its terminal (beside `composer.json`), run `composer install`. If Composer is not recognized, use your earlier assignment's PHP/Composer setup. The archive contains no generated `vendor/` folder.
3. Copy your working asgn12 `.env` to `asgn13/.env`, or copy `.env.example` to `.env` and fill in the correct database settings. The real `.env` stays beside `composer.json`, not in `public/`. Check `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` and `DB_PASS`. The API has no key.
4. Use your existing birds/members tables. `sql/reference_schema.sql` shows the expected structure. If you need a fresh **test** database, select that new empty database first in phpMyAdmin, import the reference schema, then optionally import `sql/demo_birds.sql` once. Do not overwrite or duplicate existing records. The app's existing registration can create test members; for a separate test admin, register then promote the intended username in phpMyAdmin (see schema comment). Never make public signup create admins.
5. Open `http://localhost:55000/web250/asgn13_sandbox/check_environment.php`. Confirm PHP 8.1+, `curl`, `pdo_mysql`, `json` and the writable cache folders. Use your actual port. This is checking **Apache's PHP**, which may differ from terminal PHP.
6. Browse to `http://localhost:55000/web250/asgn13/public/index.php`. Open Birds and an actual bird's View link. Check that the normal information appears and the placeholder says “Image feature coming soon.” Log in and check the personalized navigation; log out again. The asgn13 session uses its own name, so sign in again even if asgn12 was signed in.

**Checkpoint:** Bird details and authentication work before API code. If this does not work, fix the database/Composer/server problem first. Do not change Bird.php or Member.php merely to fix an API issue.

If cache folders are not writable, give the Apache/PHP account permission through your host or operating system settings; do not make the directory writable by everyone. In the graded application, no live request occurs when the cache is inaccessible. Keep `private/` protected. Use Apache rather than serving the entire application root with `php -S`, because PHP's built-in server ignores `.htaccess` and would expose private files.

## 3. Sandbox 1 — My first API: HTTP and JSON

**Optional • Ungraded • Not submitted • 15–20 minutes**

### Introduce

An endpoint is a URL that performs a defined operation. For this practice, use:

```text
https://api.inaturalist.org/v1/observations
```

A query string begins after `?` and contains key/value pairs separated by `&`. `GET` asks for information without changing the service's data. Examples of the parameters we will use:

| Parameter | Value | Why |
|---|---|---|
| `taxon_name` | `Cardinalis cardinalis` | Scientific name of the species |
| `photos` | `true` | Observations with photographs |
| `photo_license` | `cc0,cc-by` | Restrict candidates to permissively licensed photos |
| `quality_grade` | `research` | Prefer community-supported identifications |
| `per_page` | `5` | Request a small number of results |

The full URL is generated by PHP. `%20` is an encoded space, and `%2C` is an encoded comma. Encoding protects the structure of the URL. It does not authenticate the request.

### Guided sandbox

1. Open `asgn13_sandbox/01_first_api/index.php` in VS Code and browse to `http://localhost:55000/web250/asgn13_sandbox/01_first_api/index.php`. Leave `$live = false;` at first.
2. Read the URL-building section. `$params` is an associative array. `http_build_query($params, '', '&', PHP_QUERY_RFC3986)` returns a properly encoded query string. The base URL stays fixed.
3. Open `fixtures/cardinal.json`. The file is **synthetic teaching data**, not an actual iNaturalist observation, photo or attribution. It uses the shape of an API response so everyone can see the same thing. The browser prints it in readable form, without loading any image.
4. Locate this PHP code:

```php
$json = file_get_contents(__DIR__ . '/../fixtures/cardinal.json');
$data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
```

`file_get_contents()` returns a string. `json_decode()` changes the string into PHP data. With `true`, objects become associative arrays. `JSON_THROW_ON_ERROR` avoids silently treating broken JSON as a normal response. The `512` is a maximum nesting depth, not a number of results.

5. Compare the JSON and the browser's Selected values section. `$data['results']` is a list of observation arrays. `$data['results'][1]['taxon']['name']` is the scientific name in the second observation. `$data['results'][1]['photos'][1]['license_code']` is the license of its second photo. Array positions begin at 0.
6. Examine the provided `shared/JsonHttpClient.php`. Find `curl_init()`, `curl_setopt_array()`, `curl_exec()`, `curl_getinfo()` and `json_decode()`. You do **not** need to memorize cURL options. Understand their jobs:

| PHP operation | Job |
|---|---|
| `curl_init($url)` | Create an HTTP request handle. |
| `CURLOPT_RETURNTRANSFER` | Return the response as a string rather than print it. |
| `CURLOPT_CONNECTTIMEOUT`, `CURLOPT_TIMEOUT` | Stop waiting if the network is slow. |
| `curl_exec()` | Send the HTTP request and receive its body. |
| `curl_getinfo(..., CURLINFO_RESPONSE_CODE)` | Read the HTTP status code. |
| `json_decode(..., true, ...)` | Convert the successful JSON response into arrays. |

The supplied helper uses HTTPS, verifies the server certificate, sends an identifying User-Agent, checks for a 200 response, and throws an exception for network, HTTP or JSON errors. It does not disable TLS or accept an arbitrary URL supplied by a visitor.

### Experiment — predict, change, run

Add this line below the `<h2>Selected values</h2>` heading (before the loop):

```php
<p>Second scientific name: <?php print h($data['results'][1]['taxon']['name'] ?? 'Not found'); ?></p>
```

Predict what it prints. Save and refresh. Change `[1]` to `[0]`, then to `[9]`. What happens? `??` supplies a fallback for a missing key. Restore `[1]`.

If your instructor asks for a live test, set `$live = true`, save and load the page **once**. The observations and names will vary. Do not repeatedly refresh this uncached demonstration. If you see an error, read it, then set `$live = false` again and continue. In class, stagger live tests rather than have everyone call the API at the same instant.

### Checkpoint

- Offline: the page says `Synthetic offline fixture`, returns two observations, and the second scientific name is `Cardinalis cardinalis`. The first is intentionally wrong.
- Offline: the second observation has a first photo without a license, and a second photo with `cc-by`. The first photo is not suitable just because it is present.
- Live: a successful response shows current results (possibly zero); a network/HTTP failure shows a readable message. No fixed number or exact photo is promised.

**Think:** If the API returns HTTP 429 (too many requests), should the application immediately repeat the request in a loop? Why not?

## 4. Sandbox 2 — Salamander Image API: a reusable PHP class

**Optional • Ungraded • Not submitted • 20–25 minutes**

### Introduce

In earlier assignments, `Bird` used Active Record to handle database operations. Here we have another responsibility: finding a photo from an external web service. A class is useful even when it does not represent a table. `SalamanderImageAPI` is a **service class**. It returns a small array for use by a page, not HTML and not a database object.

The complete practice is supplied. You can run it without a salamanders database, Composer or login. You are learning how its API class works before transferring the same pattern to your birds application.

### Guided sandbox

1. Open `http://localhost:55000/web250/asgn13_sandbox/02_salamander_api/index.php`. Leave `$live = false`. The page should show `Source: fixture | Status: ok`, a synthetic URL ending in `medium.jpg`, `cc-by`, and a clearly labeled synthetic credit. No real image or link is loaded in this mode.
2. Open `SalamanderImageAPI.php`. Find these three methods:

```php
public static function build_url(string $scientificName): string
public static function select_photo(array $data, string $scientificName): ?array
public function find_photo(string $scientificName): array
```

The first two are `static` because their result depends only on their arguments. The third is an instance method because it uses `$this->cache`, which was configured in the constructor. The return type `?array` means an array or `null`. That is a natural way to express “no suitable photo.”

3. Read `build_url()`. Trace the scientific name into the parameters and the endpoint URL. Nothing in this method talks to MySQL.
4. Trace `select_photo()` using `fixtures/salamander.json`. The **outer** `foreach` iterates observations; the **inner** `foreach` iterates each observation's photos. The `continue` statement skips the wrong species or a photo that fails one of the rules. On the first acceptable photo, the method returns a small associative array:

```text
url          => a medium-sized image URL
attribution  => the photo's actual credit text in live mode
license      => cc0 or cc-by
source_url   => the original iNaturalist photo information page
```

Scientific names are more precise than common names, but taxonomy can change. We require an exact, case-insensitive match to the bird's database name and do not silently substitute a different species. The service requests only five observations; `null` means none of those candidates was suitable, not proof that no photo exists anywhere. The license on an observation and on an image can differ, so check each image. CC0 or CC BY is intentionally a narrower choice than all Creative Commons licenses. Preserve the credit and the link to the original license information. Only documented open-data HTTPS URLs are used; the helper rejects unexpected URLs and changes the size qualifier to `medium`.

5. In `index.php`, temporarily change `$name = 'Plethodon glutinosus';` to `$name = 'No matching species';`. Predict the result, then refresh. You should see `not_found`. Restore the exact name. This tests the method without using the network.
6. Inspect the live branch of `index.php`:

```php
$api = new SalamanderImageAPI(__DIR__ . '/cache');
$result = $api->find_photo($name);
$photo = $result['photo'];
```

The page asks for a photo. It does not need to know how cURL is configured or how the nested JSON is searched. `find_photo()` checks its cache first, then calls the HTTP helper and parser on a miss. A `try`/`catch` converts failures into `unavailable` so the page can still render. `PhotoCache` is supplied infrastructure: read it for understanding, but do not rewrite its locking or timing code.

### Experiment — cache and graceful failure

If the class can make live requests, set `$live = true`, load the page, and inspect the result. On an available photo, you should see it with its attribution and source. Refresh once; a fresh cached result should change Source from `api` to `cache`. A `not_found` or `unavailable` result also has a short cache lifetime. If blocked, keep the fixture mode and document what happened. Set `$live = false` after the demonstration.

The cache stores only JSON metadata, not image bytes or login credentials. A successful entry lasts 24 hours; a no-result entry lasts 15 minutes; a failure entry lasts one minute. The one-second gate and shared lock prevent overlapping or too-frequent uncached requests within this one installation. `source=none` means no request was made (e.g. cache unavailable or request busy). Wait before trying another uncached species. Do not manually refresh in a loop. On a shared classroom network all students together must also use the API sparingly.

### Checkpoint

In fixture mode, the correct species returns a photo array and the deliberately wrong name returns `null`. In live mode, the page should remain readable even if the API fails. Explain the difference between `select_photo()` and `find_photo()` to a classmate. Why does neither method print a `<figure>` tag?

---

## 5. Graded assignment — Integrate the Bird Image API

**100 points.** You will work in `asgn13` only. Use the two sandbox examples as a reference. These four marked edits are deliberately guided; you may use the supplied code blocks. Read each explanation, predict the result, and run the checkpoint before moving on.

| Step | File | Result |
|---|---|---|
| A01 | `private/classes/BirdImageAPI.php` | Correct API URL |
| A02 | same | Select the right, licensed photo from JSON |
| A03 | `public/bird.php` | Call the service after retrieving the bird |
| A04 | same | Display photo, credit and a fallback |

The other files are provided: `JsonHttpClient` handles the HTTP transport; `PhotoCache` manages cached metadata; `initialize.php` already includes the three new class files. Your existing database classes, helpers and authorization stay unchanged. There is no need for a new dependency or class autoloader. No API work belongs in `birds.php` or the navigation.

### A01 — Build the request URL

**What:** Replace the entire `BEGIN A01` through `END A01` region in `private/classes/BirdImageAPI.php` with this code, keeping it inside the class:

```php
// BEGIN A01
    public static function build_url(string $scientificName): string
    {
        // Encode the query values, not the whole URL. Request only a few observations.
        $parameters = [
            'taxon_name' => trim($scientificName),
            'photos' => 'true',
            'photo_license' => 'cc0,cc-by',
            'quality_grade' => 'research',
            'per_page' => 5,
        ];
        return 'https://api.inaturalist.org/v1/observations?' .
            http_build_query($parameters, '', '&', PHP_QUERY_RFC3986);
    }
    // END A01
```

**Why:** The scientific name comes from our Bird record, not from a user-supplied endpoint. We still encode it because spaces and special characters have meaning in URLs. `http_build_query()` uses the array's keys and values and returns a valid query string. The service fixes the endpoint and limits the response; it does not download all available photos. Requesting the photo licenses here narrows the candidate list. We will independently check the actual photo license in A02.

**Checkpoint:** In the terminal at the `web250` repository root, run:

```bash
php asgn13_sandbox/check_bird_api.php asgn13
```

The “Encoded, bounded API request” check now passes. Some other checks still fail until A02; that is expected. If your terminal cannot find PHP, use your installed MAMP/XAMPP PHP executable or the PHP path you configured earlier. This script does not connect to MySQL or the internet.

### A02 — Choose one photo from the response

**What:** Replace the entire `BEGIN A02` through `END A02` region of `BirdImageAPI.php` with the code below. Keep the supplied `medium_url()` method immediately below it; it validates the URL and replaces only the image-size segment. Do not remove the provided `find_photo()` or cache constructor.

```php
// BEGIN A02
    public static function select_photo(array $data, string $scientificName): ?array
    {
        foreach ($data['results'] ?? [] as $observation) {
            $name = $observation['taxon']['name'] ?? '';
            // Do not assume the first hit is the requested species.
            if (strcasecmp($name, trim($scientificName)) !== 0) {
                continue;
            }
            foreach ($observation['photos'] ?? [] as $photo) {
                $license = strtolower($photo['license_code'] ?? '');
                $credit = trim($photo['attribution'] ?? '');
                $id = filter_var($photo['id'] ?? null, FILTER_VALIDATE_INT);
                // The observation's license is not necessarily the photo's license.
                if (!in_array($license, ['cc0', 'cc-by'], true) || $credit === '' ||
                    !is_int($id) || $id <= 0) {
                    continue;
                }
                $url = self::medium_url($photo['url'] ?? '');
                if ($url === null) {
                    continue;
                }
                return [
                    'url' => $url,
                    'attribution' => $credit,
                    'license' => $license,
                    'source_url' => 'https://www.inaturalist.org/photos/' . $id,
                ];
            }
        }
        return null; // No suitable photo in this response; not a PHP error.
    }
    // END A02
```

**Why:** An API can return nothing, several observations, several photographs per observation, or a photo we are not allowed to reuse. `$data['results']` is the outer list. A scientific-name comparison rejects the wrong taxon. The nested loop checks each actual photo. `in_array(..., true)` allows only two license codes and compares strictly; `filter_var()` ensures a valid positive photo ID. `trim()` removes extra space from the attribution. The URL validator checks HTTPS and the known open-data image host/path before a browser sees it. Using a source URL built from the validated photo ID avoids trusting arbitrary links. The returned array contains only the values the page needs. It is not the whole JSON response. If none passes, return `null`.

**Trace the supplied orchestrator:** `find_photo()` calls the cache's `remember()` with the scientific name and a function. That function is called only when the cache needs a fresh result. Within the function, `JsonHttpClient::get()` receives the URL built in A01, then A02 selects the photo. `try`/`catch` translates errors into a result status rather than crashing the entire page. The `use ($scientificName)` in the anonymous function makes that local variable available inside it. You do not need to write this closure yourself today.

**Checkpoint:** Run `php asgn13_sandbox/check_bird_api.php asgn13` again. All seven checks should pass, including rejection of a restricted photo, wrong taxon, empty results, and an untrusted URL. This proves the URL construction and array processing against synthetic test data; it does not prove the network is working. If a check fails, compare just A01 and A02 with the tutorial before going on.

Commit this milestone from the repository root (first check what is staged):

```bash
git add asgn13
git diff --cached --stat
git status --short
git commit -m "Build bird image API request and photo selection"
```

### A03 — Connect the Bird record to the service

**What:** Open `public/bird.php`. At the top you will see the existing code validating the ID, loading the bird with `Bird::find_by_id($id)`, setting `$can_edit_birds`, and returning 404 if no bird is found. Replace the entire `BEGIN A03` through `END A03` PHP region **after** that not-found check and before the closing `?>`.

```php
// BEGIN A03
// Only look up a photo after the database record has been found.
$imageResult = ['status' => 'unavailable', 'photo' => null, 'source' => 'none'];
if (($_ENV['BIRD_API_ENABLED'] ?? 'true') === 'true') {
    $imageAPI = new BirdImageAPI(dirname(__DIR__) . '/private/photo_cache');
    $imageResult = $imageAPI->find_photo($bird->scientific_name);
}
$photo = $imageResult['photo'];
// END A03
```

**Why:** The database is our source of truth for the scientific name. Do not issue a request if the ID is invalid or the bird does not exist. The new object gets a cache directory using a filesystem path, not a web URL. `dirname(__DIR__)` moves from `public` to the project's root. The service returns a result array with `status`, `photo`, and `source`; `$photo` is either a smaller array or `null`. The optional `BIRD_API_ENABLED=false` in your `.env` disables lookup without affecting login, database access or editing. By default it is enabled. Use exactly lower-case `true` or `false`.

**Checkpoint:** Browse the detail page. The bird information must still appear. The starter's display placeholder remains until A04. To avoid unnecessary live requests while working, put `BIRD_API_ENABLED=false` in `.env` until after A04. If this setting already exists, edit it rather than adding a duplicate.

### A04 — Display a photograph and handle a missing result

**What:** Still in `public/bird.php`, find the HTML comment `BEGIN A04`. Replace the complete region through `END A04` with this block. It sits after the bird description and before the existing Update/Delete links.

```php
<!-- BEGIN A04 -->
<h2>Bird photograph</h2>
<?php if ($photo !== null) { ?>
    <figure>
        <img src="<?php print h($photo['url']); ?>"
             alt="<?php print h($bird->common_name); ?>"
             referrerpolicy="no-referrer">
        <figcaption>
            <?php print h($photo['attribution']); ?>
            (<?php print h(strtoupper($photo['license'])); ?>) |
            <a href="<?php print h($photo['source_url']); ?>">Photo source and license terms</a>
        </figcaption>
    </figure>
    <p>Photo information: <?php print h($imageResult['source']); ?></p>
<?php } elseif ($imageResult['status'] === 'not_found') { ?>
    <p>No suitable openly licensed photograph was found.</p>
<?php } else { ?>
    <p>Photograph temporarily unavailable. Bird information is still available.</p>
<?php } ?>
<!-- END A04 -->
```

**Why:** PHP is responsible for making the API request and returning metadata. HTML's `<img src>` tells the browser to retrieve the picture. `alt` describes it if the image itself cannot load. `h()` is the existing safe HTML escaping helper: all external strings and DB values displayed in markup should be escaped. Escaping alone does not validate a URL, which is why A02 also checks its source. The attribution identifies the contributor and license; the original photo page links to the applicable license terms. `referrerpolicy="no-referrer"` avoids sending your page's URL as a referrer when requesting the photo. The `if`/`elseif`/`else` provides a normal message for a legitimate no-result case versus a temporary API failure. Neither is a reason to hide bird information or allow unauthorized edits.

The `Photo information: api/cache` line is included for classroom debugging. It identifies where metadata came from, not whether the image file itself is cached in the browser. Do not remove it until grading is complete.

### Run the final checkpoint

1. Set `BIRD_API_ENABLED=true` in `.env` (or omit the optional setting) and save. Visit a Northern Cardinal, Eastern Bluebird, or another bird with a correct scientific name. If the bird is present in your database, click View. Check that the photo, credit, license and link appear when an eligible photo is found. The exact photo is not guaranteed.
2. Refresh the **same** detail page once. The successful metadata should show `cache`. The cache directory will contain a hashed `.json` file. Read it in VS Code if curious, but do not edit or commit it. If you see `unavailable` or `not_found`, consult the troubleshooting notes; do not repeatedly refresh.
3. Wait at least one second before trying a second species. Write the two scientific names and actual results in your README. Compare the image to the species; never use a photo you know is wrong.
4. Test failure safely: set `BIRD_API_ENABLED=false` and refresh the same bird. The temporary-unavailable message appears even if a cache exists. Existing bird details remain. Re-enable it. This is a controlled test of the page's fallback, not a simulation of every possible network error. The sandbox offline check covers no results.
5. Verify the previous permissions: as visitor, you can view birds and photos, but typing a bird edit or admin URL directly returns 403. As a member, log in and check personalized logout plus bird Create/Update/Delete links; admin pages remain forbidden. As an administrator, check Manage Members and bird edit access. Use a disposable test record if you test writes; do not delete actual course bird data. Log out and confirm Login/Register return.

## 6. Troubleshooting and deployment

| Symptom | What to check |
|---|---|
| Composer dependencies missing | Run `composer install` beside `composer.json`, not inside `public/`. |
| Dotenv or MySQL connection error | `.env` is beside `composer.json`; verify database, username, password and actual MySQL port. Start MySQL. |
| `curl` missing in environment check | Enable cURL for the PHP version Apache actually uses; restart Apache. In XAMPP/MAMP use the correct PHP configuration. |
| Offline checks fail | Verify marker boundaries, `http_build_query()` and both loops; read the exact failed check. |
| `unavailable` | Confirm `BIRD_API_ENABLED=true`, writable private cache, DNS/outbound HTTPS and CA certificates. Read the Apache/PHP error log (not a public error page). |
| HTTP 429 | Stop calls. Wait for the limit to clear; respect shared-network usage. Do not make a retry loop. |
| `not_found` | Confirm exact scientific name and spelling; the first five research-grade observations may lack acceptable photos. Try a different known species, not a different-species substitution. |
| Photo broken but credit appears | The browser loads the URL separately; image may have been removed or access blocked. Check source page and image URL; metadata expires within a day. Keep alt text and credit. |
| SSL certificate error | Use a valid trusted CA bundle; check system time and PHP cURL CA settings. Never set SSL verification to false. |
| Cache directory missing on host | Ensure `private/photo_cache/` exists after upload and PHP can write there; keep it private. |

For a local demonstration, use the environment check and offline fixture before a live request. If your webhost blocks outbound HTTPS, show the offline test and a local live attempt; document the exact restriction and the functioning fallback. Ask your instructor rather than bypassing the host's controls.

### Git and GitHub

Update `asgn13/README.md` by answering its five questions in your own words and recording your test results. Keep `.env`, `vendor/`, and cache files out of Git. `.env.example` contains placeholders and can be committed. `private/photo_cache/.gitignore` keeps the empty cache directory in Git. Never commit actual database passwords, member information, password hashes, or raw server logs.

From `web250`, stage only the graded folder and check the status before each commit:

```bash
git add asgn13
git diff --cached --stat
git status --short
git commit -m "Integrate bird photos and handle API failures"
git switch main
git merge dev-bird-api
git push origin main
```

Do not push if you see `.env` or runtime cache files in the staged list. If an earlier commit exposed a secret, remove it from the repo history with help and rotate it; a `.gitignore` alone does not remove tracked files. If your remote or default branch has a different name, use your established course workflow.

### Webhost

Deploy only the `asgn13` application. Use the same PHP version requirements and host-specific `.env` setup from asgn12. Install dependencies on the host or upload the generated `vendor/` directory separately; do not commit it. Existing compatible tables can be reused. Ensure the host can make outbound HTTPS requests. Keep `private/`, `sql/`, and real `.env` inaccessible via HTTP, preferably outside the public document root; the supplied Apache `.htaccess` files deny access when the host honors them. Verify with harmless denied-path tests (do not display or share a real `.env` file). If the host cannot protect private files, resolve this before deploying credentials.

Open the deployed site and repeat the detail, cache, login and permission checkpoints. Submit **two URLs in Moodle**:

- GitHub link directly to your completed `asgn13` folder on `main`.
- Webhost link to `asgn13/public/birds.php` (or equivalent URL for your host's public document root).

Do not submit the sandbox folders or instructor solution. Do not put passwords in Moodle or the README. Use your established instructor-approved method for any test login credentials.

## 7. Grading rubric — 100 points

| Category | Points | Full-credit evidence |
|---|---:|---|
| A01 — API request | 15 | Fixed HTTPS endpoint; encoded scientific name, license filter, research grade, photos and bounded result count. |
| A02 — Parse and select | 25 | Correct nested iteration; exact taxon, approved photo license, valid credit/source/URL; null for no match; passes offline checks. |
| A03 — Service integration and cache | 20 | Uses existing Bird scientific name, service call after valid ID, private cache, no per-row requests, cache test or documented blocked-host evidence. |
| A04 — Display and graceful fallback | 20 | Photo with escaped attributes, alt text, credit/license/source; understandable no-result/error fallback; regular details remain. |
| Previous functionality and permissions | 10 | Visitor/member/admin behavior remains intact; no unintended changes to CRUD/authorization. |
| README, Git/GitHub and deployment | 10 | Answers and actual tests, appropriate branch/commits and merged main, no secrets, correct working links or documented host restriction. |
| **Total** | **100** | |

The sandboxes are ungraded. A service outage or missing eligible photograph is not itself a grading failure. Document the offline test results, correct integration, appropriate fallback, and live attempt; your instructor can assess the code without requiring a particular photo.

## 8. Looking ahead to Assignment 14

The next assignment will introduce MVC by refactoring this one page. `Bird` already handles database data; `BirdImageAPI` handles the external service; `bird.php` still coordinates the request and renders HTML. Next time, we will separate those responsibilities without rebuilding the whole website.

## References

- [iNaturalist API v1 documentation](https://api.inaturalist.org/v1/docs/) — endpoint parameters and response structure.
- [iNaturalist API recommended practices](https://www.inaturalist.org/pages/api+recommended+practices) — considerate request rates, small queries and identification.
- [iNaturalist Open Data documentation](https://github.com/inaturalist/inaturalist-open-data) — supported image sizes, open-data URLs, photo credits.
- [iNaturalist: Can I use the photos and sounds?](https://help.inaturalist.org/en/support/solutions/articles/151000169918) — photo ownership and license checks.
- [PHP cURL](https://www.php.net/manual/en/book.curl.php), [json_decode](https://www.php.net/manual/en/function.json-decode.php), [http_build_query](https://www.php.net/manual/en/function.http-build-query.php).
