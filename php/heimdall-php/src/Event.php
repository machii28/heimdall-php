<?php

namespace Heimdall;

final class Event
{
    public function __construct(
        public readonly string $service,
        public readonly string $environment,
        public readonly ?string $version,
        public readonly string $timestampIso,
        public readonly string $level,
        public readonly string $message,
        public readonly ?array $exception = null,
        public readonly ?array $request = null,
        public readonly array $tags = [],
        public readonly array $extra = [],
    ) {}

    public function toArray(): array
    {
        return [
            'service' => $this->service,
            'environment' => $this->environment,
            'version' => $this->version,
            'timestamp' => $this->timestampIso,
            'level' => $this->level,
            'message' => $this->message,
            'exception' => $this->exception,
            'request' => $this->request,
            'tags' => (object)$this->tags,
            'extra' => (object)$this->extra,
        ];
    }
}
