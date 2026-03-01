<?php

namespace Heimdall\Http;

interface HttpClientInterface
{
    public function postJson(string $url, array $payload, int $timeoutMs): array;
}
