<?php

namespace App\Data;

final readonly class Instance
{
    public function __construct(
        public string $key,
        public bool $connected,
        public ?string $userId = null,
    ) {}
}
