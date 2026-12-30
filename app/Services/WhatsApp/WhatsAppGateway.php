<?php

namespace App\Services\WhatsApp;

use App\Data\Contact;
use App\Data\Group;
use App\Data\Instance;
use App\Data\Label;
use App\Data\OutgoingMessage;
use App\Data\WhatsAppProfile;
use Illuminate\Support\Collection;

/**
 * Every method throws a WhatsAppException when the operation fails, so an
 * empty result always means "there is nothing", never "something broke".
 */
interface WhatsAppGateway
{
    /** @return Collection<int, Instance> */
    public function instances(): Collection;

    public function createInstance(string $key, ?string $webhookUrl = null): void;

    /** Starts a connection and returns the QR code image, when there is one. */
    public function connect(string $key): ?string;

    public function qrCode(string $key): ?string;

    public function logout(string $key): void;

    public function delete(string $key): void;

    /** @return Collection<int, Contact> */
    public function contacts(string $key): Collection;

    /** @return Collection<int, Group> */
    public function groups(string $key): Collection;

    /** @return Collection<int, Label> */
    public function labels(string $key): Collection;

    public function profile(string $key): ?WhatsAppProfile;

    public function send(OutgoingMessage $message): void;
}
