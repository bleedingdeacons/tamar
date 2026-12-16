<?php

declare(strict_types=1);

/*
 * Tamar logs through Scribe, so it works with any logger or none. The channel
 * each class writes to is what the log is searched by, so it stays the same.
 */

// No covers(): this checks how the classes are put together, not code they run.

it('logs through Scribe on its own channel', function (string $class, string $channel) {
    expect(class_uses($class))->toContain(\Scribe\HasLogger::class);

    $logChannel = new ReflectionMethod($class, 'logChannel');

    expect($logChannel->invoke(null))->toBe($channel);
})->with([
    'SettingsPage' => [\Tamar\Admin\SettingsPage::class, 'tamar'],
    'HuntgroupFormBuilder' => [\Tamar\Forwarding\HuntgroupFormBuilder::class, 'tamar'],
    'HuntgroupPageParser' => [\Tamar\Forwarding\HuntgroupPageParser::class, 'tamar'],
    'Plugin' => [\Tamar\Plugin::class, 'tamar'],
]);

it('keeps Tamar\'s channel for the logging inherited from Beacon', function () {
    $logChannel = new ReflectionMethod(\Tamar\Forwarding\HuntgroupCallForwardingService::class, 'logChannel');

    expect($logChannel->invoke(null))->toBe('tamar');
});
