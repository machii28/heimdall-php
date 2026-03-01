# Heimdall in Laravel (Standalone, Opt-In)

This guide shows the recommended integration pattern:

- No Log tap  
- No forced logging integration  
- Fully opt-in  
- Framework-agnostic core  

---

# 1️⃣ Install

```bash
composer require heimdall/heimdall
```

---

# 2️⃣ Add Configuration

Create:

config/heimdall.php

```php
<?php

return [
    'service' => env('HEIMDALL_SERVICE', env('APP_NAME', 'laravel-app')),
    'environment' => env('HEIMDALL_ENV', env('APP_ENV', 'production')),
    'version' => env('HEIMDALL_VERSION', null),

    'discord_webhook' => env('HEIMDALL_DISCORD_WEBHOOK'),
    'slack_webhook' => env('HEIMDALL_SLACK_WEBHOOK'),

    'redact_keys' => ['authorization', 'cookie', 'password', 'token'],
];
```

---

# 3️⃣ Bind Heimdall in AppServiceProvider

```php
use Heimdall\Heimdall;
use Heimdall\HeimdallReporter;
use Heimdall\Http\CurlHttpClient;
use Heimdall\Transport\DiscordWebhookTransport;
use Heimdall\Transport\SlackWebhookTransport;
use Heimdall\Format\DefaultFormatter;
use App\Heimdall\LaravelRequestContextProvider;

public function register(): void
{
    $this->app->singleton(Heimdall::class, function () {

        $http = new CurlHttpClient();
        $fmt  = new DefaultFormatter();

        $transports = [];

        if ($url = config('heimdall.discord_webhook')) {
            $transports[] = new DiscordWebhookTransport($http, $fmt, $url);
        }

        if ($url = config('heimdall.slack_webhook')) {
            $transports[] = new SlackWebhookTransport($http, $fmt, $url);
        }

        return new Heimdall(
            service: config('heimdall.service'),
            environment: config('heimdall.environment'),
            version: config('heimdall.version'),
            transports: $transports,
            redactKeys: config('heimdall.redact_keys', [])
        );
    });

    $this->app->singleton(HeimdallReporter::class, function ($app) {
        return new HeimdallReporter(
            heimdall: $app->make(Heimdall::class),
            contextProvider: $app->make(LaravelRequestContextProvider::class),
            defaultTags: ['app' => config('app.name')]
        );
    });
}
```

---

# 4️⃣ Use Anywhere

```php
public function store(HeimdallReporter $heimdall)
{
    try {
        // business logic
    } catch (Throwable $e) {
        $heimdall->exception(
            $e,
            extra: ['order_id' => 123],
            tags: ['component' => 'checkout']
        );
    }
}
```
