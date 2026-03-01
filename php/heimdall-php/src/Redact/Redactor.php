<?php

namespace Heimdall\Redact;

final class Redactor
{
    private array $keys;

    public function __construct(array $extraKeys = [])
    {
        $default = ['authorization', 'cookie', 'set-cookie', 'password', 'passwd', 'secret', 'token', 'api_key', 'apikey'];
        $all = array_map('strtolower', array_merge($default, $extraKeys));
        $this->keys = array_fill_keys($all, true);
    }

    public function redact(mixed $value): mixed
    {
        if (!is_array($value)) return $value;

        $out = [];
        foreach ($value as $k => $v) {
            $key = is_string($k) ? strtolower($k) : null;

            if ($key !== null && isset($this->keys[$key])) {
                $out[$k] = '[REDACTED]';
                continue;
            }

            $out[$k] = is_array($v) ? $this->redact($v) : $v;
        }
        return $out;
    }
}
