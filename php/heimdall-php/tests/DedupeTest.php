<?php

namespace Heimdall\Tests;

use Heimdall\Dedupe\Dedupe;
use PHPUnit\Framework\TestCase;

final class DedupeTest extends TestCase
{
    public function test_dedupe_suppresses_repeats_within_window(): void
    {
        $d = new Dedupe(30);
        $this->assertTrue($d->shouldSend('abc'));
        $this->assertFalse($d->shouldSend('abc'));
        $this->assertTrue($d->shouldSend('def'));
    }
}
