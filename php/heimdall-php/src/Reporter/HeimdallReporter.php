<?php

namespace Heimdall\Reporter;

use Heimdall\Context\ContextProviderInterface;
use Heimdall\Heimdall;
use Throwable;

final class HeimdallReporter
{
    public function __construct(
        private readonly Heimdall $heimdall,
        private readonly ?ContextProviderInterface $contextProvider = null,
        private readonly array $defaultTags = []
    ) {}

    public function exception(Throwable $e, array $extra = [], array $tags = [], ?string $message = null): void
    {
        $ctx = $this->mergeContext($extra, $tags);
        $this->heimdall->captureException($e, $ctx, $message);
    }

    public function message(string $message, array $extra = [], array $tags = [], string $level = 'error'): void
    {
        $ctx = $this->mergeContext($extra, $tags);
        $this->heimdall->captureMessage($message, $ctx, $level);
    }

    private function mergeContext(array $extra, array $tags): array
    {
        $base = $this->contextProvider?->context() ?? [];

        $baseTags = (isset($base['tags']) && is_array($base['tags'])) ? $base['tags'] : [];
        $baseExtra = (isset($base['extra']) && is_array($base['extra'])) ? $base['extra'] : [];

        $mergedTags = array_merge($this->defaultTags, $baseTags, $tags);
        $mergedExtra = array_merge($baseExtra, $extra);

        $out = [
            'tags' => $mergedTags,
            'extra' => $mergedExtra,
        ];

        if (isset($base['request'])) {
            $out['request'] = $base['request'];
        }

        return $out;
    }
}