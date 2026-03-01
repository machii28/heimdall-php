<?php

namespace Heimdall\Tests;

use Heimdall\Event;
use Heimdall\Format\DefaultFormatter;
use PHPUnit\Framework\TestCase;

final class FormatterTest extends TestCase
{
    public function test_formats_discord_payload(): void
    {
        $e = new Event(
            service: 'svc',
            environment: 'prod',
            version: '1',
            timestampIso: '2026-03-01T00:00:00Z',
            level: 'error',
            message: 'msg',
            exception: ['type' => 'RuntimeException', 'message' => 'Boom'],
            request: null,
            tags: [],
            extra: []
        );

        $fmt = new DefaultFormatter();
        $payload = $fmt->formatForDiscord($e);

        $this->assertArrayHasKey('content', $payload);
        $this->assertStringContainsString('svc', $payload['content']);
        $this->assertStringContainsString('Boom', $payload['content']);
    }
}
