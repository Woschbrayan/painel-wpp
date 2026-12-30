<?php

namespace App\Data;

final readonly class Group
{
    public function __construct(
        public string $id,
        public string $name,
    ) {}
}
