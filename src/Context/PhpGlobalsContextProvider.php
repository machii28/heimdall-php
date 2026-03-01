<?php

namespace Heimdall\Context;

final class PhpGlobalsContextProvider implements ContextProviderInterface
{
    public function context(): array
    {
        $server = $_SERVER ?? [];

        return [
            'request' => [
                'method' => $server['REQUEST_METHOD'] ?? null,
                'url' => $server['REQUEST_URI'] ?? null,
                'ip' => $server['REMOTE_ADDR'] ?? null,
                'user_agent' => $server['HTTP_USER_AGENT'] ?? null,
            ],
        ];
    }
}