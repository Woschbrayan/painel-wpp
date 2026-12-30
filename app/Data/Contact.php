<?php

namespace App\Data;

final readonly class Contact
{
    public function __construct(
        public string $id,
        public string $name,
        public string $lastMessage,
        public string $date,
    ) {}
}
