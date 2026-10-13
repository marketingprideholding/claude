<?php
declare(strict_types=1);

/** Escape for HTML output. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Turn a display phone number into a tel: value. */
function tel(string $phone): string
{
    return preg_replace('/[^0-9+]/', '', $phone);
}

/** Per-session CSRF token. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_valid(?string $token): bool
{
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

/**
 * Render the official logo if the file exists, otherwise a clearly marked slot
 * so nobody mistakes a placeholder for the real mark.
 */
function logo(string $variant = 'default'): string
{
    $path = ($variant === 'light' && is_file(__DIR__ . '/../' . SITE['logo_light'])) ? SITE['logo_light'] : SITE['logo'];
    if (is_file(__DIR__ . '/../' . $path)) {
        return '<img src="' . e($path) . '" alt="' . e(SITE['name']) . '" class="brand-logo">';
    }
    return '<span class="logo-slot"><strong>' . e(SITE['name']) . '</strong><small>Original logo file</small></span>';
}

/**
 * Responsive image with a styled placeholder fallback until official photography is supplied.
 * $tone: 'dark' | 'light'
 */
function picture(string $src, string $alt, string $label, string $ratio = 'ratio-4x3', string $tone = 'dark'): string
{
    $ratioClass = 'ratio ' . $ratio;
    if ($src !== '' && is_file(__DIR__ . '/../' . $src)) {
        return '<div class="' . e($ratioClass) . ' media"><img src="' . e($src) . '" alt="' . e($alt) . '" loading="lazy" class="object-fit-cover"></div>';
    }
    return '<div class="' . e($ratioClass) . ' media ph ph-' . e($tone) . '" role="img" aria-label="' . e($alt) . '">'
         . '<span class="ph-cap"><b>' . e($label) . '</b>' . e($alt) . '</span></div>';
}

/** Small yellow tag marking content that still needs confirmation from the client. */
function verify(string $text): string
{
    return '<span class="tag-verify">' . e($text) . '</span>';
}
