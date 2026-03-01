<?php

namespace Heimdall\Context;

final class PhpRequestContext
{
    public static function capture(): array
    {
        $server = $_SERVER ?? [];

        return [
            'method' => $server['REQUEST_METHOD'] ?? null,
            'url' => $server['REQUEST_URI'] ?? null,
            'ip' => $server['REMOTE_ADDR'] ?? null,
            'user_agent' => $server['HTTP_USER_AGENT'] ?? null,
        ];
    }
}
