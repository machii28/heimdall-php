<?php

namespace Heimdall\Transport;

use Heimdall\Event;
use Heimdall\Format\MessageFormatterInterface;
use Heimdall\Http\HttpClientInterface;

final class DiscordWebhookTransport implements TransportInterface
{
    public function __construct(
        private readonly HttpClientInterface $http,
        private readonly MessageFormatterInterface $formatter,
        private readonly string $webhookUrl,
        private readonly int $timeoutMs = 2500
    ) {}

    public function name(): string { return 'discord_webhook'; }

    public function send(Event $event): void
    {
        try {
            $payload = $this->formatter->formatForDiscord($event);
            $this->http->postJson($this->webhookUrl, $payload, $this->timeoutMs);
        } catch (\Throwable) {
            throw new \RuntimeException('Failed to send discord webhook');
        }
    }
}
