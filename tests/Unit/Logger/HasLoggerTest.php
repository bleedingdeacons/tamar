<?php

declare(strict_types=1);

namespace Tamar\Tests\Unit\Logger;

use Tamar\Logger\HasLogger;

covers(HasLogger::class);

/** Stands in for Sentinel's channel, which this suite does not load. */
class RecordingLogChannel
{
    /** @var list<array{string, list<mixed>}> */
    public array $lines = [];

    /** @param list<mixed> $arguments */
    public function __call(string $level, array $arguments): void
    {
        $this->lines[] = [$level, $arguments];
    }
}

class_alias(RecordingLogChannel::class, 'Sentinel_Log_Channel');

class LoggerHost
{
    use HasLogger {
        log as private resolveChannel;
    }

    public static ?\Sentinel_Log_Channel $channel = null;

    public static function log(): ?\Sentinel_Log_Channel
    {
        return self::$channel ?? self::resolveChannel();
    }
}

const LOG_LEVELS = ['emergency', 'alert', 'critical', 'error', 'warning', 'notice', 'info', 'debug'];

afterEach(function () {
    LoggerHost::$channel = null;
});

it('offers every level Sentinel has', function () {
    LoggerHost::$channel = new \Sentinel_Log_Channel();

    foreach (LOG_LEVELS as $level) {
        LoggerHost::{'log' . ucfirst($level)}('m', ['k' => 'v']);
    }

    expect(LoggerHost::$channel->lines)->toBe(array_map(
        static fn (string $level): array => [$level, ['m', ['k' => 'v']]],
        LOG_LEVELS,
    ));
});

it('does nothing when Sentinel is not there', function () {
    foreach (LOG_LEVELS as $level) {
        LoggerHost::{'log' . ucfirst($level)}('m');
    }

    expect(LoggerHost::log())->toBeNull();
});
