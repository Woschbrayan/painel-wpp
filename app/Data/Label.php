<?php

namespace App\Data;

final readonly class Label
{
    public function __construct(
        public string $id,
        public string $name,
    ) {}
}
