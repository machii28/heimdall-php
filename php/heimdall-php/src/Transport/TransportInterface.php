<?php

namespace Heimdall\Transport;

use Heimdall\Event;

interface TransportInterface
{
    public function name(): string;

    public function send(Event $event): void;
}
