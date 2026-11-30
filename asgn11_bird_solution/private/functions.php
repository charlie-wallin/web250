<?php

function url_for(string $script_path): string
{
    return $script_path;
}

function u(string $string = ''): string
{
    return rawurlencode($string);
}

// PHP 8.1+ deprecates passing null to htmlspecialchars().
// Convert null to an empty string before escaping.
function h($string = ''): string
{
    return htmlspecialchars((string) ($string ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function redirect_to(string $location): never
{
    header('Location: ' . $location);
    exit;
}

function is_logged_in(): bool
{
    return isset($_SESSION['member_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        $_SESSION['message'] = 'Please log in before managing birds.';
        redirect_to('login.php');
    }
}

function log_in_member(Member $member): void
{
    session_regenerate_id(true);
    $_SESSION['member_id'] = $member->id;
    $_SESSION['username'] = $member->username;
    $_SESSION['role'] = $member->role;
}

function log_out_member(): void
{
    $_SESSION = [];


    // Check whether PHP is configured to use cookies
    // to keep track of a user's session.
    //
    // ini_get() reads a setting from PHP's configuration.
    //
    // 'session.use_cookies' is normally enabled (1).
    //
    // If enabled, PHP uses a session cookie to associate
    // the user's browser with their session on the server.
    if (ini_get('session.use_cookies')) {

        // Retrieve the settings PHP used when creating
        // the session cookie.
        //
        // This returns an associative array containing
        // information such as:
        //
        // 'lifetime'  - How long the cookie should last
        // 'path'      - URL path where the cookie is valid
        // 'domain'    - Domain associated with the cookie
        // 'secure'    - Whether the cookie requires HTTPS
        // 'httponly'  - Whether JavaScript is blocked from
        //               accessing the cookie
        //
        // We retrieve these settings because deleting
        // the cookie requires matching its original
        // name, path, and domain.
        $params = session_get_cookie_params();

        // Ask the browser to delete the session cookie.
        //
        // IMPORTANT:
        // setcookie() does not immediately delete a cookie.
        // Instead, it sends a Set-Cookie HTTP header
        // instructing the browser to replace the existing
        // cookie with an expired one.
        setcookie(

            // FIRST ARGUMENT: COOKIE NAME
            //
            // session_name() returns PHP's session cookie
            // name, commonly "PHPSESSID".
            //
            // This identifies which cookie to remove.
            session_name(),

            // SECOND ARGUMENT: COOKIE VALUE
            //
            // An empty string replaces the cookie's value.
            //
            // This is not enough to delete the cookie by
            // itself. We must also set an expiration date
            // in the past.
            '',

            // THIRD ARGUMENT: EXPIRATION TIME
            //
            // time() returns the current Unix timestamp
            // (the number of seconds since Jan 1, 1970).
            //
            // Subtracting 42000 seconds sets the expiration
            // to approximately 11 hours and 40 minutes ago.
            //
            // Because the expiration is in the past,
            // the browser should discard the cookie.
            time() - 42000,

            // FOURTH ARGUMENT: COOKIE PATH
            //
            // The cookie's original URL path.
            //
            // For example, "/" means the cookie is
            // available throughout the website.
            //
            // Matching the original path is important
            // when removing the correct cookie.
            $params['path'],

            // FIFTH ARGUMENT: COOKIE DOMAIN
            //
            // The domain associated with the original
            // session cookie.
            //
            // For example: "example.com"
            //
            // Using the original domain helps ensure
            // that we target the correct cookie.
            $params['domain'],

            // SIXTH ARGUMENT: SECURE FLAG
            //
            // true  = Cookie is sent only over HTTPS.
            // false = Cookie may also be sent over HTTP.
            //
            // We preserve the original setting.
            $params['secure'],

            // SEVENTH ARGUMENT: HTTPONLY FLAG
            //
            // true  = JavaScript cannot access the cookie
            //         through document.cookie.
            //
            // false = JavaScript may be able to access it.
            //
            // HttpOnly helps protect session cookies
            // from being stolen through some forms of
            // cross-site scripting (XSS).
            $params['httponly']
        );
    } // End of session cookie check



    session_destroy();
}

function current_username(): string
{
    return (string) ($_SESSION['username'] ?? '');
}

function display_session_message(): string
{
    $message = (string) ($_SESSION['message'] ?? '');
    unset($_SESSION['message']);
    return $message;
}
