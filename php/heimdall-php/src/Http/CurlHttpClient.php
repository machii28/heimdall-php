<?php

namespace Heimdall\Http;

final class CurlHttpClient implements HttpClientInterface
{
    public function postJson(string $url, array $payload, int $timeoutMs): array
    {
        $ch = curl_init($url);
        if ($ch === false) {
            return ['status' => 0, 'body' => 'curl_init_failed'];
        }

        $json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => $json,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT_MS => $timeoutMs,
            CURLOPT_TIMEOUT_MS => $timeoutMs,
        ]);

        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($body === false) {
            $body = curl_error($ch) ?: 'curl_exec_failed';
            $status = 0;
        }

        curl_close($ch);
        return ['status' => $status, 'body' => (string) $body];
    }
}
