<?php

namespace App\Services\WhatsApp;

use App\Data\Contact;
use App\Data\Group;
use App\Data\Instance;
use App\Data\Label;
use App\Data\OutgoingMessage;
use App\Data\WhatsAppProfile;
use App\Enums\MessageType;
use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class HttpWhatsAppGateway implements WhatsAppGateway
{
    public function __construct(
        private readonly ?string $baseUrl,
        private readonly ?string $apiKey,
        private readonly int $timeout = 15,
        private readonly int $connectTimeout = 5,
    ) {}

    public function instances(): Collection
    {
        return $this->items($this->get('instance/list'), 'data')
            ->filter(fn (array $item) => filled($item['instance_key'] ?? null))
            ->map(fn (array $item) => new Instance(
                key: (string) $item['instance_key'],
                connected: ($item['phone_connected'] ?? false) === true,
                userId: $item['user']['id'] ?? null,
            ))
            ->values();
    }

    public function createInstance(string $key, ?string $webhookUrl = null): void
    {
        $payload = ['name' => $key, 'webhook' => $webhookUrl !== null];

        if ($webhookUrl !== null) {
            $payload['webhookUrl'] = $webhookUrl;
        }

        $this->write('instance/create', fn (PendingRequest $http, string $path) => $http->post($path, $payload));
    }

    public function connect(string $key): ?string
    {
        return $this->get('instance/connect', $key)->json('qrcode');
    }

    public function qrCode(string $key): ?string
    {
        return $this->get('instance/qr', $key)->json('response.qrcode');
    }

    public function logout(string $key): void
    {
        $this->write('instance/logout', fn (PendingRequest $http, string $path) => $http->delete($path), $key);
    }

    public function delete(string $key): void
    {
        $this->write('instance/delete', fn (PendingRequest $http, string $path) => $http->delete($path), $key);
    }

    public function contacts(string $key): Collection
    {
        // The API returns messages, so keep only the latest one of each chat.
        return $this->items($this->get('chat/all', $key), 'data')
            ->whereNotNull('jid')
            ->groupBy('jid')
            ->map(function (Collection $messages, string $jid) {
                $latest = $messages->last();

                return new Contact(
                    id: $jid,
                    name: (string) ($latest['name'] ?? ''),
                    lastMessage: (string) ($latest['conversation'] ?? ''),
                    date: (string) ($latest['date'] ?? ''),
                );
            })
            ->values();
    }

    public function groups(string $key): Collection
    {
        return $this->items($this->get('group/all', $key), 'data')
            ->whereNotNull('jid')
            ->map(fn (array $item) => new Group((string) $item['jid'], (string) ($item['name'] ?? '')))
            ->values();
    }

    public function labels(string $key): Collection
    {
        return $this->items($this->get('label/all', $key), 'data')
            ->map(fn (array $item) => new Label((string) ($item['id'] ?? ''), (string) ($item['name'] ?? '')))
            ->values();
    }

    public function profile(string $key): ?WhatsAppProfile
    {
        $data = $this->get('instance/profile', $key)->json('data');

        if (! is_array($data)) {
            return null;
        }

        return new WhatsAppProfile(
            id: (string) ($data['id'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            picture: $data['picture'] ?? null,
            connected: ! ($data['error'] ?? false),
        );
    }

    public function send(OutgoingMessage $message): void
    {
        [$endpoint, $payload] = match ($message->type) {
            MessageType::Text => ['message/text', ['message' => $message->text, 'mentions' => []]],
            MessageType::Presence => ['message/set-presence', ['status' => $message->presence, 'delay' => $message->delay]],
            MessageType::Seen => ['message/send-seen', []],
            default => ["message/{$message->type->value}", [
                'caption' => (string) $message->caption,
                'viewOnce' => $message->viewOnce ? '1' : '',
            ]],
        };

        $payload = ['number' => $message->recipient, ...$payload];

        $this->write($endpoint, function (PendingRequest $http, string $path) use ($message, $payload) {
            if ($message->file !== null) {
                $http = $http->attach('file', $message->file->get(), $message->file->getClientOriginalName());
            }

            return $http->post($path, $payload);
        }, $message->instance);
    }

    private function get(string $endpoint, ?string $key = null): Response
    {
        return $this->request($endpoint, fn (PendingRequest $http, string $path) => $http->get($path), $key);
    }

    /**
     * Some API versions answer HTTP 200 with {"error": true} when a command
     * fails, so writes need this additional check.
     */
    private function write(string $endpoint, Closure $callback, ?string $key = null): void
    {
        $response = $this->request($endpoint, $callback, $key);

        if ($response->json('error') === true) {
            throw WhatsAppException::rejected($endpoint, $response->status());
        }
    }

    private function request(string $endpoint, Closure $callback, ?string $key): Response
    {
        if (blank($this->baseUrl) || blank($this->apiKey)) {
            throw WhatsAppException::notConfigured();
        }

        $http = Http::baseUrl($this->baseUrl)
            ->withHeaders(['x-api-key' => $this->apiKey])
            ->acceptJson()
            ->timeout($this->timeout)
            ->connectTimeout($this->connectTimeout);

        try {
            $response = $callback($http, $key === null ? $endpoint : $endpoint.'/'.rawurlencode($key));
        } catch (ConnectionException) {
            // The original exception carries the full URL, so it is not chained.
            throw WhatsAppException::unreachable($endpoint);
        }

        if (! $response->successful()) {
            throw WhatsAppException::rejected($endpoint, $response->status());
        }

        return $response;
    }

    /** @return Collection<int, array<string, mixed>> */
    private function items(Response $response, string $path): Collection
    {
        return collect($response->json($path))->filter(fn (mixed $item) => is_array($item))->values();
    }
}
