<?php

const ADMIN_CONFIG = __DIR__ . '/data/admin.json';

function startAdminSession(): void
{
    session_start([
        'use_strict_mode' => 1,
        'use_only_cookies' => 1,
        'cookie_httponly' => true,
        'cookie_secure' => ($_SERVER['HTTPS'] ?? 'off') === 'on',
        'cookie_samesite' => 'Lax',
    ]);
    header('Cache-Control: no-store');
}

function adminCredentials(): ?array
{
    if (!is_file(ADMIN_CONFIG)) {
        return null;
    }

    $json = file_get_contents(ADMIN_CONFIG);
    $credentials = $json === false ? null : json_decode($json, true);

    if (!isset($credentials['username'], $credentials['password_hash'])
        || !is_string($credentials['username']) || !is_string($credentials['password_hash'])) {
        return null;
    }

    return $credentials;
}

function adminSessionKey(array $credentials): string
{
    return hash('sha256', $credentials['username'] . "\n" . $credentials['password_hash']);
}

function adminIsSignedIn(?array $credentials): bool
{
    return $credentials !== null && isset($_SESSION['admin_key'])
        && hash_equals(adminSessionKey($credentials), $_SESSION['admin_key']);
}

function csrfToken(): string
{
    return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}

function validCsrfToken($token): bool
{
    return is_string($token) && hash_equals(csrfToken(), $token);
}
