<?php

namespace Heimdall\Format;

use Heimdall\Event;

interface MessageFormatterInterface
{
    public function formatForDiscord(Event $event): array;

    public function formatForSlack(Event $event): array;
}
