<?php

namespace App\Support;

/**
 * Inline SVG icon markup (Lucide, see resources/icons.php).
 */
final class Icons
{
    /** @var array<string, string>|null */
    private static ?array $icons = null;

    public static function markup(string $name): string
    {
        self::$icons ??= require resource_path('icons.php');

        return self::$icons[$name] ?? '';
    }
}
