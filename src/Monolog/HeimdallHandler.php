<?php

namespace Heimdall\Monolog;

use Heimdall\Heimdall;
use Monolog\Handler\AbstractProcessingHandler;
use Monolog\Level;
use Monolog\LogRecord;

final class HeimdallHandler extends AbstractProcessingHandler
{
    public function __construct(
        private readonly Heimdall $heimdall,
        Level $level = Level::Error,
        bool $bubble = true
    ) {
        parent::__construct($level, $bubble);
    }

    protected function write(LogRecord $record): void
    {
        $ctx = $record->context ?? [];
        $e = $ctx['exception'] ?? $ctx['throwable'] ?? null;

        if ($e instanceof \Throwable) {
            $this->heimdall->captureException($e, [
                'tags' => [
                    'logger' => 'monolog',
                    'channel' => $record->channel,
                    'level' => $record->level->getName(),
                ],
                'extra' => [
                    'context' => $ctx,
                    'extra' => $record->extra ?? [],
                ],
            ], $record->message);
        }
    }
}
