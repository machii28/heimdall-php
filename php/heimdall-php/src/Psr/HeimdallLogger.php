<?php

namespace Heimdall\Psr;

use Heimdall\Heimdall;
use Psr\Log\AbstractLogger;

final class HeimdallLogger extends AbstractLogger
{
    public function __construct(private readonly Heimdall $heimdall) {}

    public function log($level, $message, array $context = []): void
    {
        $e = $context['exception'] ?? $context['throwable'] ?? null;

        if ($e instanceof \Throwable) {
            $this->heimdall->captureException(
                $e,
                context: [
                    'tags' => ['logger' => 'psr-3'],
                    'extra' => [
                        'level' => (string)$level,
                        'context' => $context,
                    ],
                ],
                message: (string)$message
            );
            return;
        }
    }
}
