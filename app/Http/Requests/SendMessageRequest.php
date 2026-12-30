<?php

namespace App\Http\Requests;

use App\Data\OutgoingMessage;
use App\Enums\MessageType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendMessageRequest extends FormRequest
{
    public const PRESENCES = ['available', 'composing', 'recording', 'unavailable'];

    protected function prepareForValidation(): void
    {
        $number = $this->input('number');

        // Accept formatted phone numbers such as "+55 (41) 99999-0000".
        if (is_string($number) && ! str_contains($number, '@')) {
            $this->merge(['number' => preg_replace('/[\s()+.-]/', '', $number)]);
        }
    }

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        $type = MessageType::tryFrom((string) $this->string('type'));

        return [
            'instance' => ['required', 'string', 'max:255'],
            'number' => ['required', 'string', 'regex:/\A\d{8,20}(-\d{1,20})?(@(s\.whatsapp\.net|c\.us|g\.us|lid))?\z/'],
            'type' => ['required', Rule::enum(MessageType::class)],
            'message' => [Rule::requiredIf($type === MessageType::Text), 'nullable', 'string', 'max:4096'],
            'file' => $type?->isMedia()
                ? ['required', 'file', 'extensions:'.implode(',', $type->allowedExtensions()), 'max:'.config('whatsapp.max_upload_kb')]
                : ['exclude'],
            'caption' => ['nullable', 'string', 'max:1024'],
            'view_once' => ['nullable', 'boolean'],
            'status' => [Rule::requiredIf($type === MessageType::Presence), 'nullable', Rule::in(self::PRESENCES)],
            'delay' => ['nullable', 'integer', 'between:0,60000'],
        ];
    }

    public function toMessage(): OutgoingMessage
    {
        $data = $this->validated();

        return new OutgoingMessage(
            instance: $data['instance'],
            recipient: $data['number'],
            type: MessageType::from($data['type']),
            text: $data['message'] ?? null,
            file: $data['file'] ?? null,
            caption: $data['caption'] ?? null,
            viewOnce: $this->boolean('view_once'),
            presence: $data['status'] ?? null,
            delay: (int) ($data['delay'] ?? 0),
        );
    }
}
