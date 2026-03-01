<?php

namespace Heimdall\Tests;

use Heimdall\Redact\Redactor;
use PHPUnit\Framework\TestCase;

final class RedactorTest extends TestCase
{
    public function test_redacts_default_keys(): void
    {
        $r = new Redactor();
        $out = $r->redact([
            'authorization' => 'Bearer abc',
            'nested' => ['password' => 'secret', 'ok' => 'yes'],
        ]);

        $this->assertSame('[REDACTED]', $out['authorization']);
        $this->assertSame('[REDACTED]', $out['nested']['password']);
        $this->assertSame('yes', $out['nested']['ok']);
    }
}
