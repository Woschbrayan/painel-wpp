<?php

namespace App\Data;

final readonly class WhatsAppProfile
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $picture,
        public bool $connected,
    ) {}
}
