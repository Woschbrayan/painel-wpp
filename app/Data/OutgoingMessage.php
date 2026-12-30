<?php

namespace App\Data;

use App\Enums\MessageType;
use Illuminate\Http\UploadedFile;

final readonly class OutgoingMessage
{
    public function __construct(
        public string $instance,
        public string $recipient,
        public MessageType $type,
        public ?string $text = null,
        public ?UploadedFile $file = null,
        public ?string $caption = null,
        public bool $viewOnce = false,
        public ?string $presence = null,
        public int $delay = 0,
    ) {}
}
