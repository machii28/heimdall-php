# heimdall/heimdall (PHP)

Heimdall is a lightweight, framework-agnostic error reporting client that sends alerts to Discord and Slack via incoming webhooks.

It is designed to:

- Work in plain PHP
- Work in any framework
- Be safe (never throw while reporting)
- Be cross-language compatible (shared event schema in `/spec/event.schema.json`)
- Be opt-in (not forced into your logging pipeline)

---

# Installation

```bash
composer require heimdall/heimdall
```

---

# Quick Start (Plain PHP)

```php
use Heimdall\Heimdall;
use Heimdall\HeimdallReporter;
use Heimdall\Http\CurlHttpClient;
use Heimdall\Transport\DiscordWebhookTransport;
use Heimdall\Transport\SlackWebhookTransport;
use Heimdall\Format\DefaultFormatter;
use Heimdall\Context\PhpGlobalsContextProvider;

$http = new CurlHttpClient();
$fmt  = new DefaultFormatter();

$heimdall = new Heimdall(
    service: 'my-api',
    environment: 'prod',
    version: '1.0.0',
    transports: [
        new DiscordWebhookTransport($http, $fmt, getenv('DISCORD_WEBHOOK')),
        new SlackWebhookTransport($http, $fmt, getenv('SLACK_WEBHOOK')),
    ]
);

$reporter = new HeimdallReporter(
    heimdall: $heimdall,
    contextProvider: new PhpGlobalsContextProvider(),
    defaultTags: ['service' => 'my-api']
);

try {
    throw new RuntimeException("Boom");
} catch (Throwable $e) {
    $reporter->exception(
        $e,
        extra: ['order_id' => 123],
        tags: ['component' => 'checkout']
    );
}
```

---

# Sending Messages Without Exceptions

```php
$reporter->message(
    message: 'Checkout latency high',
    extra: ['p95_ms' => 1200],
    tags: ['component' => 'checkout'],
    level: 'warning'
);
```

---

# Laravel

Heimdall integrates cleanly with Laravel using an opt-in standalone service.

See:

docs/laravel.md
