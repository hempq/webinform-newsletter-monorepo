<?php

declare(strict_types=1);

namespace App;

use Dotenv\Dotenv;

/**
 * Application bootstrap utilities.
 *
 * - Loads environment variables from .env files if present.
 * - Idempotent: calling init() multiple times will not reload.
 * - Supports optional .env.local overlay.
 */
final class Bootstrap {
    /** @var bool */
    private static $loaded = false;

    private function __construct() {}

    public static function init(string $root = null): void {
        if (self::$loaded) {
            return;
        }

        $root = $root ?: self::detectProjectRoot();

        $dotenv = Dotenv::createImmutable($root, ['.env', '.env.local']);
        $dotenv->safeLoad();

        self::$loaded = true;
    }

    private static function detectProjectRoot(): string {
        return dirname(__DIR__);
    }
}
