<?php

namespace Tests\Unit;

use App\Enums\MessageType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class MessageTypeTest extends TestCase
{
    #[DataProvider('types')]
    public function test_only_file_based_types_are_media(MessageType $type, bool $isMedia): void
    {
        $this->assertSame($isMedia, $type->isMedia());
    }

    public static function types(): array
    {
        return [
            'text' => [MessageType::Text, false],
            'image' => [MessageType::Image, true],
            'video' => [MessageType::Video, true],
            'audio' => [MessageType::Audio, true],
            'document' => [MessageType::Document, true],
            'presence' => [MessageType::Presence, false],
            'seen' => [MessageType::Seen, false],
        ];
    }
}
