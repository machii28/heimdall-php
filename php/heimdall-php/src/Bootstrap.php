<?php

namespace Heimdall;

use Heimdall\Context\PhpRequestContext;

final class Bootstrap
{
    public static function register(Heimdall $heimdall, bool $includeRequestContext = true): void
    {
        set_exception_handler(function (\Throwable $e) use ($heimdall, $includeRequestContext) {
            $ctx = $includeRequestContext ? ['request' => PhpRequestContext::capture()] : [];
            $heimdall->captureException($e, $ctx, 'Uncaught exception');
            throw $e;
        });

        set_error_handler(function (int $severity, string $message, string $file, int $line) use ($heimdall, $includeRequestContext) {
            if (!(error_reporting() & $severity)) return false;
            $e = new \ErrorException($message, 0, $severity, $file, $line);
            $ctx = $includeRequestContext ? ['request' => PhpRequestContext::capture()] : [];
            $heimdall->captureException($e, $ctx, 'PHP error');
            return false;
        });
    }
}
