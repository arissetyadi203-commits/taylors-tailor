<?php
/**
 * Runtime configuration loader for Taylor's Tailor.
 *
 * Precedence (highest to lowest):
 * 1. Optional untracked `includes/config.local.php` returning an associative array.
 * 2. Environment variables (`APP_ENV`, `TT_DEMO_MODE`, `TT_DB_*` or `DB_*`, `TT_SHIPPING_FEE`, `TT_DAILY_CAPACITY`).
 * 3. Safe local XAMPP development defaults.
 */

$ttLocalConfigPath = __DIR__ . '/config.local.php';
$ttLocalConfig = is_file($ttLocalConfigPath) ? require $ttLocalConfigPath : [];
if (!is_array($ttLocalConfig)) {
    $ttLocalConfig = [];
}

/**
 * Resolve a configuration value from local overrides, environment variables, or a default.
 */
function tt_config_raw(array $local, array $keys, $default = null) {
    foreach ($keys as $key) {
        if (array_key_exists($key, $local) && $local[$key] !== null && $local[$key] !== '') {
            return $local[$key];
        }
        $envVal = getenv($key);
        if ($envVal !== false && $envVal !== '') {
            return $envVal;
        }
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return $_ENV[$key];
        }
        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            return $_SERVER[$key];
        }
    }
    return $default;
}

/**
 * Parse a boolean configuration toggle safely across bool, int, and string inputs.
 */
function tt_config_bool(array $local, array $keys, bool $default): bool {
    $raw = tt_config_raw($local, $keys, null);
    if ($raw === null) {
        return $default;
    }
    if (is_bool($raw)) {
        return $raw;
    }
    $parsed = filter_var($raw, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    return $parsed ?? $default;
}

$ttAppEnv = strtolower(trim((string)tt_config_raw($ttLocalConfig, ['APP_ENV', 'TT_ENV'], 'development')));
if (!in_array($ttAppEnv, ['development', 'staging', 'production'], true)) {
    $ttAppEnv = 'development';
}

define('APP_ENV', $ttAppEnv);
define('DB_HOST', (string)tt_config_raw($ttLocalConfig, ['TT_DB_HOST', 'DB_HOST', 'MYSQLHOST'], '127.0.0.1'));
define('DB_PORT', max(1, (int)tt_config_raw($ttLocalConfig, ['TT_DB_PORT', 'DB_PORT', 'MYSQLPORT'], 3306)));
define('DB_NAME', (string)tt_config_raw($ttLocalConfig, ['TT_DB_NAME', 'DB_NAME', 'MYSQLDATABASE'], 'taylors_tailor'));
define('DB_USER', (string)tt_config_raw($ttLocalConfig, ['TT_DB_USER', 'DB_USER', 'MYSQLUSER'], 'root'));
define('DB_PASS', (string)tt_config_raw($ttLocalConfig, ['TT_DB_PASS', 'DB_PASS', 'MYSQLPASSWORD'], ''));
define('SHIPPING_FEE', max(0, (int)tt_config_raw($ttLocalConfig, ['TT_SHIPPING_FEE', 'SHIPPING_FEE'], 35000)));

// true  = orders are auto-marked PAID (no gateway yet) and Studio uses demo inline MFA. MUST be false in production.
// false = orders stay "pending_payment" until confirmed by cashier/admin in Studio, and demo inline MFA is disabled.
define('DEMO_MODE', tt_config_bool($ttLocalConfig, ['TT_DEMO_MODE', 'DEMO_MODE'], APP_ENV !== 'production'));

// How many orders the studio can start per day. Drives the "estimated ready" date:
// +1 day for every DAILY_CAPACITY orders already in production. Tune it to your real pace.
define('DAILY_CAPACITY', max(1, (int)tt_config_raw($ttLocalConfig, ['TT_DAILY_CAPACITY', 'DAILY_CAPACITY'], 3)));

unset($ttLocalConfigPath, $ttLocalConfig, $ttAppEnv);
