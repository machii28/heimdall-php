<?php

namespace Heimdall\Format;

use Heimdall\Event;

final class DefaultFormatter implements MessageFormatterInterface
{
    public function formatForDiscord(Event $event): array
    {
        $title = sprintf('[%s] %s', $event->environment, $event->service);

        $exType = $event->exception['type'] ?? 'Error';
        $exMsg  = $event->exception['message'] ?? $event->message;

        $content = sprintf("**%s**\n**%s:** %s", $title, $exType, $this->trim((string)$exMsg, 800));
        return ['content' => $this->trim($content, 1800)];
    }

    public function formatForSlack(Event $event): array
    {
        $title = sprintf('[%s] %s', $event->environment, $event->service);

        $exType = $event->exception['type'] ?? 'Error';
        $exMsg  = $event->exception['message'] ?? $event->message;

        $text = sprintf("*%s*\n*%s:* %s", $title, $exType, $this->trim((string)$exMsg, 1200));
        return ['text' => $this->trim($text, 3500)];
    }

    private function trim(string $s, int $max): string
    {
        if (mb_strlen($s) <= $max) return $s;
        return mb_substr($s, 0, $max) . '…';
    }
}
