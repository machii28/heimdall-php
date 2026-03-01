<?php

namespace Heimdall\Dedupe;

final class Dedupe
{
    private array $seen = [];

    public function __construct(private readonly int $windowSeconds = 30) {}

    public function shouldSend(string $fingerprint): bool
    {
        $now = time();
        $cutoff = $now - $this->windowSeconds;

        foreach ($this->seen as $fp => $ts) {
            if ($ts < $cutoff) unset($this->seen[$fp]);
        }

        if (isset($this->seen[$fingerprint])) {
            return false;
        }

        $this->seen[$fingerprint] = $now;
        return true;
    }
}
