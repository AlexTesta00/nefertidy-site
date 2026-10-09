<?php

declare(strict_types=1);

/*
 * Shared bootstrap for every public page.
 *
 * Require it at the very top of a page, before any output:
 *
 *     require_once __DIR__ . '/../private/bootstrap.php';
 *
 * This file is identical on all the sites: per-site settings live in
 * private/site.php and the UI strings in private/strings.php.
 */

/* ------------------------------------------------------------------------
 * Output helpers
 * --------------------------------------------------------------------- */

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Escapes $value and renders **text** in bold (used by translated strings
 * that need emphasis, see private/strings.php).
 */
function richText(string $value): string
{
    return (string) preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', e($value));
}

/**
 * Encodes $value as a JavaScript literal that is safe inside an inline
 * <script> block.
 */
function jsValue(mixed $value): string
{
    return json_encode(
        $value,
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
            | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR
    );
}

/* ------------------------------------------------------------------------
 * URLs
 * --------------------------------------------------------------------- */

function isHttps(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function baseUrl(): string
{
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    return (isHttps() ? 'https' : 'http') . '://' . $host;
}

/**
 * URL path of the folder that contains the current script, without the
 * trailing slash: '' when the site is served from the domain root
 * (production), e.g. '/giselle/public' on a local XAMPP checkout.
 */
function appBasePath(): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $directory = str_replace('\\', '/', dirname(is_string($scriptName) ? $scriptName : ''));
    $directory = trim($directory, '/');

    if ($directory === '' || $directory === '.') {
        return '';
    }

    return '/' . implode('/', array_map(
        static fn (string $segment): string => rawurlencode($segment),
        explode('/', $directory)
    ));
}

/**
 * Only two page ids exist: 'index' and 'profile'. Anything else is 'index'.
 */
function normalizePageId(string $page): string
{
    return $page === 'profile' ? 'profile' : 'index';
}

/**
 * Absolute URL of one of the site's own pages ('index' or 'profile').
 * Never built from arbitrary input, so it cannot become an open redirect.
 */
function pageUrl(string $page): string
{
    $root = baseUrl() . appBasePath();

    return normalizePageId($page) === 'profile' ? $root . '/profile.php' : $root . '/';
}

function redirectTo(string $location): never
{
    header('Location: ' . $location, true, 302);
    exit;
}

function isAllowedUrl(string $url): bool
{
    $parts = parse_url($url);

    return isset($parts['scheme'], $parts['host'])
        && in_array(strtolower($parts['scheme']), ['http', 'https'], true);
}

/* ------------------------------------------------------------------------
 * Site configuration, translations and links
 * --------------------------------------------------------------------- */

/**
 * Per-site settings from private/site.php, normalised with safe defaults.
 */
function loadSite(): array
{
    static $site = null;

    if (is_array($site)) {
        return $site;
    }

    $config = require __DIR__ . '/site.php';
    $config = is_array($config) ? $config : [];

    $text = static fn (string $key, string $default = ''): string =>
        isset($config[$key]) && is_string($config[$key]) ? $config[$key] : $default;

    $lang = $text('lang', 'en');
    $adsenseClient = $text('adsenseClient');

    $site = [
        'name' => $text('name'),
        'lang' => preg_match('/^[a-z]{2}$/', $lang) === 1 ? $lang : 'en',
        'legalName' => $text('legalName'),
        'legalAddress' => $text('legalAddress'),
        'legalEmail' => $text('legalEmail'),
        'legalUpdated' => $text('legalUpdated'),
        'hostingProvider' => $text('hostingProvider'),
        'adsenseClient' => $adsenseClient !== '' ? $adsenseClient : null,
        'consentBanner' => ($config['consentBanner'] ?? false) === true,
        'adultContent' => ($config['adultContent'] ?? false) === true,
    ];

    return $site;
}

/**
 * UI string in the site language (private/strings.php), falling back to
 * English and then to the key itself. {placeholders} are replaced with
 * $vars, e.g. t('footer.copyright', ['year' => '2026', 'name' => 'Giselle']).
 */
function t(string $key, array $vars = []): string
{
    static $strings = null;

    if (!is_array($strings)) {
        $loaded = require __DIR__ . '/strings.php';
        $strings = is_array($loaded) ? $loaded : [];
    }

    $text = $strings[loadSite()['lang']][$key] ?? $strings['en'][$key] ?? $key;

    if ($vars === []) {
        return $text;
    }

    $replacements = [];

    foreach ($vars as $name => $value) {
        $replacements['{' . $name . '}'] = (string) $value;
    }

    return strtr($text, $replacements);
}

/**
 * True when Google AdSense is configured and must wait for the consent
 * given in the site's own cookie banner (private/consent.php).
 */
function consentBannerEnabled(): bool
{
    $site = loadSite();

    return $site['adsenseClient'] !== null && $site['consentBanner'];
}

/**
 * <meta> tag that lets Google AdSense verify the site even though the
 * AdSense script itself only loads after consent. Empty without AdSense.
 */
function adsenseAccountMeta(): string
{
    $client = loadSite()['adsenseClient'];

    return $client === null ? '' : '<meta name="google-adsense-account" content="' . e($client) . '">';
}

/**
 * Links from private/settings.json. Invalid entries are skipped and
 * 'isExclusive' is always a bool (default false).
 */
function loadLinks(string $filePath): array
{
    if (!is_file($filePath) || !is_readable($filePath)) {
        return [];
    }

    try {
        $json = file_get_contents($filePath);

        if ($json === false) {
            return [];
        }

        $data = json_decode(
            $json,
            associative: true,
            flags: JSON_THROW_ON_ERROR
        );

        if (!is_array($data)) {
            return [];
        }

        $links = array_values(array_filter($data, static function ($item): bool {
            return is_array($item)
                && isset($item['nome'], $item['link'], $item['icona'])
                && is_string($item['nome'])
                && is_string($item['link'])
                && is_string($item['icona'])
                && $item['nome'] !== ''
                && $item['link'] !== ''
                && $item['icona'] !== '';
        }));

        return array_map(static function (array $item): array {
            $item['isExclusive'] = ($item['isExclusive'] ?? false) === true;

            return $item;
        }, $links);
    } catch (JsonException) {
        return [];
    }
}

/**
 * Data controller details filled in private/site.php, as escaped HTML keyed
 * by field ('legalName', 'legalAddress', 'legalEmail'). Empty fields are left
 * out; when all of them are empty the legal pages describe the controller
 * with generic wording instead.
 */
function legalControllerDetails(): array
{
    $site = loadSite();
    $details = [];

    foreach (['legalName', 'legalAddress'] as $field) {
        if (trim($site[$field]) !== '') {
            $details[$field] = e(trim($site[$field]));
        }
    }

    if (trim($site['legalEmail']) !== '') {
        $details['legalEmail'] = legalEmailLink(trim($site['legalEmail']));
    }

    return $details;
}

/**
 * The controller's email as a mailto link (plain text if it is not a valid address).
 */
function legalEmailLink(string $email): string
{
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return e($email);
    }

    return '<a href="mailto:' . e($email) . '">' . e($email) . '</a>';
}

/* ------------------------------------------------------------------------
 * In-app browsers (Instagram, Facebook, Messenger, Threads, TikTok)
 * --------------------------------------------------------------------- */

function currentUserAgent(): string
{
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

    return is_string($userAgent) ? $userAgent : '';
}

/**
 * Returns 'threads', 'instagram', 'messenger', 'facebook', 'tiktok' or null.
 *
 * The order matters: the Threads user agent also contains "Instagram" and
 * the Messenger one also contains the Facebook tokens. Crawlers and
 * link-preview bots (facebookexternalhit, Bytespider, Googlebot,
 * Twitterbot...) are never treated as in-app browsers.
 */
function detectInAppBrowser(string $ua): ?string
{
    $ua = strtolower($ua);

    if ($ua === '' || preg_match('/bot\b|spider|crawler|externalhit|facebookcatalog|meta-externalagent/', $ua) === 1) {
        return null;
    }

    $tokensByApp = [
        'threads' => ['barcelona'],
        'instagram' => ['instagram'],
        'messenger' => ['messenger', 'orca-android', 'orca'],
        'facebook' => ['fbav', 'fban', 'fb_iab', 'fb4a', 'fbios'],
        'tiktok' => ['musical_ly', 'bytedancewebview', 'tiktok', 'trill_', 'aweme'],
    ];

    foreach ($tokensByApp as $app => $tokens) {
        foreach ($tokens as $token) {
            if (str_contains($ua, $token)) {
                return $app;
            }
        }
    }

    return null;
}

/**
 * Returns 'ios', 'android' or 'other'.
 */
function detectMobileOs(string $ua): string
{
    $ua = strtolower($ua);

    if (preg_match('/iphone|ipad|ipod/', $ua) === 1) {
        return 'ios';
    }

    return str_contains($ua, 'android') ? 'android' : 'other';
}

function inAppBrowserName(?string $app): string
{
    return match ($app) {
        'threads' => 'Threads',
        'instagram' => 'Instagram',
        'messenger' => 'Messenger',
        'facebook' => 'Facebook',
        'tiktok' => 'TikTok',
        default => t('inapp.this_app'),
    };
}

/**
 * Path of the cookie set by the cookie banner (private/consent.php): the
 * folder the site is served from.
 */
function cookiePath(): string
{
    $path = appBasePath();

    return $path === '' ? '/' : $path;
}

/**
 * Sends visitors who are inside an in-app browser to the interstitial
 * (open-browser.php?page=...). Call it at the top of index.php and
 * profile.php, before any output.
 */
function inAppGuard(string $page): void
{
    header('Vary: User-Agent');

    if (detectInAppBrowser(currentUserAgent()) === null) {
        return;
    }

    // Root-relative (not "./"), so URLs with extra path info such as
    // /profile.php/foo cannot turn into a redirect loop.
    redirectTo(appBasePath() . '/open-browser.php?page=' . normalizePageId($page));
}
