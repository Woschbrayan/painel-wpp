<?php

namespace App\Enums;

enum MessageType: string
{
    case Text = 'text';
    case Image = 'image';
    case Video = 'video';
    case Audio = 'audio';
    case Document = 'doc';
    case Presence = 'presence';
    case Seen = 'seen';

    public function isMedia(): bool
    {
        return $this->allowedExtensions() !== [];
    }

    public function label(): string
    {
        return match ($this) {
            self::Text => __('Text'),
            self::Image => __('Image'),
            self::Video => __('Video'),
            self::Audio => __('Audio'),
            self::Document => __('Document'),
            self::Presence => __('Presence'),
            self::Seen => __('Mark as read'),
        };
    }

    /**
     * @return list<string>
     */
    public function allowedExtensions(): array
    {
        return match ($this) {
            self::Image => ['jpg', 'jpeg', 'png', 'webp'],
            self::Video => ['mp4', '3gp'],
            self::Audio => ['mp3', 'ogg', 'm4a', 'aac', 'wav'],
            self::Document => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv', 'zip'],
            default => [],
        };
    }
}
