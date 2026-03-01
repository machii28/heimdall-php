<?php

namespace Heimdall\Context;

interface ContextProviderInterface
{
    public function context(): array;
}