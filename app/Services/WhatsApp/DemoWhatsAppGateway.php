<?php

namespace App\Services\WhatsApp;

use App\Data\Contact;
use App\Data\Group;
use App\Data\Instance;
use App\Data\Label;
use App\Data\OutgoingMessage;
use App\Data\WhatsAppProfile;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Collection;

/**
 * Synthetic data for local demonstrations. Nothing leaves the application and
 * every name, number and message below is fictional.
 */
class DemoWhatsAppGateway implements WhatsAppGateway
{
    private const CACHE_KEY = 'whatsapp.demo.instances';

    public function __construct(private readonly Repository $cache) {}

    public function instances(): Collection
    {
        return collect($this->state())
            ->map(fn (bool $connected, string $key) => new Instance($key, $connected, $connected ? $this->numberFor($key) : null))
            ->values();
    }

    public function createInstance(string $key, ?string $webhookUrl = null): void
    {
        $state = $this->state();

        if (array_key_exists($key, $state)) {
            throw WhatsAppException::duplicateInstance();
        }

        $this->store([...$state, $key => false]);
    }

    public function connect(string $key): ?string
    {
        $this->ensureExists($key);
        $this->store([...$this->state(), $key => true]);

        return $this->placeholderQrCode();
    }

    public function qrCode(string $key): ?string
    {
        $this->ensureExists($key);

        return $this->placeholderQrCode();
    }

    public function logout(string $key): void
    {
        $this->ensureExists($key);
        $this->store([...$this->state(), $key => false]);
    }

    public function delete(string $key): void
    {
        $this->ensureExists($key);
        $this->store(collect($this->state())->except($key)->all());
    }

    public function contacts(string $key): Collection
    {
        if (! $this->isConnected($key)) {
            return collect();
        }

        $names = ['Ana Exemplo', 'Bruno Teste', 'Carla Modelo', 'Diego Amostra', 'Elisa Demo', 'Fábio Ficção', 'Gina Sample', 'Hugo Mock', 'Iris Placeholder', 'João Protótipo', 'Karen Fixture', 'Leo Sandbox'];
        $messages = ['Bom dia! O pedido já saiu?', 'Obrigada pelo atendimento.', 'Can you send the invoice?', 'Combinado, até amanhã.'];

        return collect($names)->map(fn (string $name, int $i) => new Contact(
            id: sprintf('55000000%04d@s.whatsapp.net', $i + 1),
            name: $name,
            lastMessage: $messages[$i % count($messages)],
            date: now()->startOfDay()->subDays($i)->addHours(9)->format('Y-m-d H:i'),
        ));
    }

    public function groups(string $key): Collection
    {
        if (! $this->isConnected($key)) {
            return collect();
        }

        return collect(['Equipe de Suporte', 'Entregas', 'Product Team'])
            ->map(fn (string $name, int $i) => new Group(sprintf('12000000000000%02d@g.us', $i + 1), $name));
    }

    public function labels(string $key): Collection
    {
        if (! $this->isConnected($key)) {
            return collect();
        }

        return collect(['Novo cliente', 'Aguardando pagamento', 'Pedido concluído'])
            ->map(fn (string $name, int $i) => new Label((string) ($i + 1), $name));
    }

    public function profile(string $key): ?WhatsAppProfile
    {
        $connected = $this->isConnected($key);

        return new WhatsAppProfile(
            id: $connected ? $this->numberFor($key) : '',
            name: $connected ? 'Loja Exemplo' : '',
            picture: null,
            connected: $connected,
        );
    }

    public function send(OutgoingMessage $message): void
    {
        if (! $this->isConnected($message->instance)) {
            throw WhatsAppException::rejected('demo/send', 409);
        }
    }

    private function numberFor(string $key): string
    {
        return sprintf('55000001%04d@s.whatsapp.net', crc32($key) % 10000);
    }

    private function isConnected(string $key): bool
    {
        $this->ensureExists($key);

        return $this->state()[$key];
    }

    private function ensureExists(string $key): void
    {
        if (! array_key_exists($key, $this->state())) {
            throw WhatsAppException::rejected('demo', 404);
        }
    }

    /** @return array<string, bool> */
    private function state(): array
    {
        return $this->cache->get(self::CACHE_KEY, ['support' => true, 'sales' => true, 'delivery' => false]);
    }

    /** @param array<string, bool> $state */
    private function store(array $state): void
    {
        $this->cache->forever(self::CACHE_KEY, $state);
    }

    /** An obviously fake image: it must never look like a scannable code. */
    private function placeholderQrCode(): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 240"><rect width="240" height="240" fill="#f4f4f5"/>'
            .'<g fill="none" stroke="#a1a1aa" stroke-width="10"><rect x="25" y="25" width="50" height="50"/><rect x="165" y="25" width="50" height="50"/><rect x="25" y="165" width="50" height="50"/></g>'
            .'<text x="120" y="132" text-anchor="middle" font-family="sans-serif" font-size="34" font-weight="700" fill="#3f3f46">DEMO</text></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
