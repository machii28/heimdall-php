<?php

namespace Heimdall;

use Heimdall\Dedupe\Dedupe;
use Heimdall\Redact\Redactor;
use Heimdall\Transport\TransportInterface;

final class Heimdall
{
    private array $transports;

    private Redactor $redactor;
    private Dedupe $dedupe;

    public function __construct(
        private readonly string $service,
        private readonly string $environment,
        private readonly ?string $version,
        array $transports,
        array $redactKeys = [],
        int $dedupeWindowSeconds = 30
    ) {
        $this->transports = $transports;
        $this->redactor = new Redactor($redactKeys);
        $this->dedupe = new Dedupe($dedupeWindowSeconds);
    }

    public function captureException(\Throwable $e, array $context = [], ?string $message = null): ?Event
    {
        $context = $this->redactor->redact($context);
        $norm = $this->normalizeContext($context);

        $event = new Event(
            service: $this->service,
            environment: $this->environment,
            version: $this->version,
            timestampIso: gmdate('c'),
            level: 'error',
            message: $message ?? 'Unhandled exception',
            exception: [
                'type' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'stack' => $this->trimStack($e->getTraceAsString(), 8000),
            ],
            request: $norm['request'],
            tags: $norm['tags'],
            extra: $norm['extra']
        );

        $fingerprint = hash('sha256', implode('|', [
            $event->service,
            $event->environment,
            $event->exception['type'] ?? '',
            $event->exception['message'] ?? '',
            $event->exception['file'] ?? '',
            (string)($event->exception['line'] ?? ''),
        ]));

        if (!$this->dedupe->shouldSend($fingerprint)) {
            return null;
        }

        foreach ($this->transports as $t) {
            try { $t->send($event); } catch (\Throwable) {}
        }

        return $event;
    }

    public function captureMessage(string $message, array $context = [], string $level = 'error'): ?Event
    {
        $context = $this->redactor->redact($context);
        $norm = $this->normalizeContext($context);

        $event = new Event(
            service: $this->service,
            environment: $this->environment,
            version: $this->version,
            timestampIso: gmdate('c'),
            level: $level,
            message: $message,
            exception: null,
            request: $norm['request'],
            tags: $norm['tags'],
            extra: $norm['extra']
        );

        $fingerprint = hash('sha256', implode('|', [
            $event->service,
            $event->environment,
            $event->level,
            $event->message,
        ]));

        if (!$this->dedupe->shouldSend($fingerprint)) {
            return null;
        }

        foreach ($this->transports as $t) {
            try { $t->send($event); } catch (\Throwable) {}
        }

        return $event;
    }

    public function toJson(Event $event): string
    {
        return json_encode($event->toArray(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function normalizeContext(array $context): array
    {
        $request = null;
        if (isset($context['request']) && is_array($context['request'])) {
            $request = $context['request'];
        }

        $tags = [];
        if (isset($context['tags']) && is_array($context['tags'])) {
            foreach ($context['tags'] as $k => $v) {
                if (!is_string($k)) continue;
                if (is_string($v) || is_numeric($v) || is_bool($v)) {
                    $tags[$k] = (string)$v;
                }
            }
        }

        $extra = [];
        if (isset($context['extra']) && is_array($context['extra'])) {
            $extra = $context['extra'];
        } else {
            $extra = $context;
        }

        unset($extra['request'], $extra['tags'], $extra['extra']);
        return ['request' => $request, 'tags' => $tags, 'extra' => $extra];
    }

    private function trimStack(string $stack, int $max): string
    {
        if (strlen($stack) <= $max) return $stack;
        return substr($stack, 0, $max) . "\n...(trimmed)";
    }
}
