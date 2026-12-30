<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInstanceRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:64', 'regex:/\A[A-Za-z0-9_-]+\z/'],
            'webhook' => ['nullable', 'boolean'],
            'webhook_url' => ['nullable', 'required_if_accepted:webhook', 'url:http,https', 'max:2048'],
        ];
    }

    public function webhookUrl(): ?string
    {
        return $this->boolean('webhook') ? $this->validated('webhook_url') : null;
    }
}
