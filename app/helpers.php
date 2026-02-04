<?php

declare(strict_types=1);

/**
 * Escape output for HTML context.
 *
 * @param string $value
 * @return string
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Build an application URL.
 *
 * @param string $path
 * @param string $baseUrl
 * @return string
 */
function url(string $path, string $baseUrl = ''): string
{
    $baseUrl = rtrim($baseUrl, '/');
    $path = ltrim($path, '/');

    return $baseUrl === '' ? '/' . $path : $baseUrl . '/' . $path;
}
