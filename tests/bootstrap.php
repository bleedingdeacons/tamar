<?php

declare(strict_types=1);

/**
 * Tamar test bootstrap (Pest, running on PHPUnit).
 *
 * WordPress stand-ins come from bleedingdeacons/wp-mocks, shared across the
 * plugin suite. Its bootstrap loads Patchwork before anything patchable, so
 * anything below that defines WordPress functions of its own must stay after
 * the Bootstrap::load() call, not before it.
 *
 * The Beacon library Tamar builds on is a Composer dependency, so the autoloader
 * below supplies it.
 */

use BleedingDeacons\WpMocks\Bootstrap;
use BleedingDeacons\WpMocks\WpState;

require_once __DIR__ . '/../vendor/autoload.php';

Bootstrap::load(['wordpress']);

// What the code under test logs is kept in WpState::$logs, as [channel, level,
// message, context], and emptied before each test.
\Scribe\LoggerRegistry::bind(new \Scribe\CallbackProvider(
    static function (string $channel, string $level, string $message, array $context): void {
        \BleedingDeacons\WpMocks\WpState::$logs[] = [$channel, $level, $message, $context];
    }
));

// Makes plugins_url()/plugin_dir_url() answer with Tamar's own path.
WpState::$pluginSlug = 'tamar';

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}

// WP-CLI's symbols, for tests/Unit/RulesCommandTest.php. Loaded after
// Bootstrap::load() so Patchwork can redefine the WP_CLI\Utils functions;
// WP_CLI::error() throws here where the real one exits.
require_once __DIR__ . '/../stubs/wp-cli.php';
