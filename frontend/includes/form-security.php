
<?php
/**
 * Session bootstrap, CSRF tokens and form helpers.
 */

// Buffer output so session cookies and redirect headers remain sendable.
@ob_start();

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');

    if (getenv('VERCEL')) {
        ini_set('session.cookie_secure', '1');
    }

    if (!headers_sent()) {
        @session_start();
    }
}

require_once __DIR__ . '/config.php';

const CSRF_FIELD       = 'csrf_token';
const CSRF_SESSION_KEY = 'csrf_token';
const FORM_TTL_SECONDS = 7200;

/* Per-IP throttle applied to the public contact, comment and newsletter forms. */
const FORM_RATE_MAX_REQUESTS   = 5;
const FORM_RATE_WINDOW_SECONDS = 600;

/**
 * Returns the current URL for form submissions.
 *
 * Public pages use extensionless URLs.
 * Blog article comments post back to their clean article URL.
 * Existing query parameters are preserved.
 */
function form_action()
{
    $uri = isset($_SERVER['REQUEST_URI'])
        ? (string) $_SERVER['REQUEST_URI']
        : '';

    $path = parse_url($uri, PHP_URL_PATH);
    $query = parse_url($uri, PHP_URL_QUERY);

    if (!is_string($path) || $path === '') {
        return '';
    }

    $path = str_replace('\\', '/', $path);

    // Normalize trailing slashes, preserving the homepage.
    if ($path !== '/') {
        $path = rtrim($path, '/');
    }

    $publicPages = array(
        'index',
        'about',
        'blog',
        'contact',
        'disclaimer',
        'faq',
        'privacy-policy',
        'property',
        'resources',
        'seo',
        'services',
        'sitemap',
        'team',
        'terms-and-conditions',
        'web-development',
    );

    // Convert only known public .php URLs to clean URLs.
    $file = basename($path);

    if (substr($file, -4) === '.php') {
        $page = substr($file, 0, -4);

        if (in_array($page, $publicPages, true)) {
            $lastSlash = strrpos($path, '/');

            $directory = ($lastSlash === false || $lastSlash === 0)
                ? ''
                : substr($path, 0, $lastSlash);

            $path = $directory . '/' . $page;
        }
    }

    // The canonical homepage URL is /.
    if ($path === '/index') {
        $path = '/';
    }

    // Preserve the original query string.
    if (is_string($query) && $query !== '') {
        $path .= '?' . $query;
    }

    return $path;
}

/** Returns the current CSRF token, generating one if needed. */
function csrf_token()
{
    if (empty($_SESSION[CSRF_SESSION_KEY])) {
        $_SESSION[CSRF_SESSION_KEY] = bin2hex(random_bytes(32));
    }

    return $_SESSION[CSRF_SESSION_KEY];
}

/** Outputs a hidden CSRF input. */
function csrf_field()
{
    echo '<input type="hidden" name="' . CSRF_FIELD . '" value="'
        . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8')
        . '">';
}

/** Verifies the submitted token. Returns true when valid. */
function csrf_verify()
{
    $submitted = isset($_POST[CSRF_FIELD])
        ? (string) $_POST[CSRF_FIELD]
        : '';

    return !empty($_SESSION[CSRF_SESSION_KEY])
        && is_string($submitted)
        && hash_equals($_SESSION[CSRF_SESSION_KEY], $submitted);
}

/** Renders one inline validation error message. */
function field_error($errors, $key)
{
    if (empty($errors[$key])) {
        return;
    }

    echo '<span class="form-error" style="color:#e04b4b;font-size:13px;display:block;margin-top:5px;">'
        . htmlspecialchars($errors[$key], ENT_QUOTES, 'UTF-8')
        . '</span>';
}

/** Writes a submitted value back into a form field. */
function old_value($data, $key)
{
    return isset($data[$key])
        ? htmlspecialchars((string) $data[$key], ENT_QUOTES, 'UTF-8')
        : '';
}

/** Redirects and stops execution, guarding against header injection. */
function redirect_to($path)
{
    $path = preg_replace('/[\r\n]/', '', $path);

    header('Location: ' . $path, true, 303);
    exit;
}

/* -------------------------------------------------------------------------
 * Per-IP rate limiting for the public forms.
 *
 * A small JSON file in the system temp directory counts submissions per client
 * IP inside a rolling window. The temp directory stays writable on both XAMPP
 * and Vercel, where the project folder itself is read-only.
 * ---------------------------------------------------------------------- */

/** Path to the counter file for one form bucket (e.g. "contact"). */
function form_rate_limit_path($bucket)
{
    $bucket = preg_replace('/[^a-z0-9_-]/i', '', (string) $bucket);
    return rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR
        . 'webgrowth-rate-' . $bucket . '.json';
}

/** The client IP the current request is throttled by. */
function form_rate_limit_key()
{
    return isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : 'unknown';
}

/** Reads the counter file, dropping timestamps outside the window. */
function form_rate_limit_read($bucket)
{
    $path = form_rate_limit_path($bucket);

    if (!is_file($path) || !is_readable($path)) {
        return array();
    }

    $data = json_decode((string) @file_get_contents($path), true);

    if (!is_array($data)) {
        return array();
    }

    $now    = time();
    $window = FORM_RATE_WINDOW_SECONDS;
    $clean  = array();

    foreach ($data as $ip => $times) {
        if (!is_array($times)) {
            continue;
        }

        $recent = array_values(array_filter($times, function ($ts) use ($now, $window) {
            return $now - (int) $ts < $window;
        }));

        if (!empty($recent)) {
            $clean[$ip] = $recent;
        }
    }

    return $clean;
}

/** Persists the counter file. */
function form_rate_limit_write($bucket, array $data)
{
    @file_put_contents(
        form_rate_limit_path($bucket),
        json_encode($data, JSON_UNESCAPED_SLASHES),
        LOCK_EX
    );
}

/** True when this IP has reached the submission limit for the bucket. */
function form_rate_limit_exceeded($bucket)
{
    $data = form_rate_limit_read($bucket);
    $key  = form_rate_limit_key();

    return isset($data[$key]) && count($data[$key]) >= FORM_RATE_MAX_REQUESTS;
}

/** Records one submission attempt for this IP. */
function form_rate_limit_hit($bucket)
{
    $data  = form_rate_limit_read($bucket);
    $key   = form_rate_limit_key();
    $times = isset($data[$key]) ? $data[$key] : array();
    $times[] = time();
    $data[$key] = $times;

    form_rate_limit_write($bucket, $data);
}
