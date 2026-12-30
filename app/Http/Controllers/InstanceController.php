<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInstanceRequest;
use App\Services\WhatsApp\WhatsAppGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InstanceController extends Controller
{
    public function __construct(private readonly WhatsAppGateway $whatsapp) {}

    public function index(): View
    {
        return view('instances.index', ['instances' => $this->whatsapp->instances()]);
    }

    public function store(StoreInstanceRequest $request): RedirectResponse
    {
        $this->whatsapp->createInstance($request->validated('name'), $request->webhookUrl());

        return to_route('instances.index')->with('success', __('Instance created.'));
    }

    public function connect(string $key): RedirectResponse
    {
        // The QR code is flashed so refreshing the page never reconnects.
        return to_route('instances.qr', $key)->with('qrcode', $this->whatsapp->connect($key));
    }

    public function qr(string $key): View
    {
        $qrCode = session('qrcode') ?? $this->whatsapp->qrCode($key);

        return view('instances.qr', [
            'instanceKey' => $key,
            'qrCode' => is_string($qrCode) && str_starts_with($qrCode, 'data:image/') ? $qrCode : null,
        ]);
    }

    public function logout(string $key): RedirectResponse
    {
        $this->whatsapp->logout($key);

        return to_route('instances.index')->with('success', __('Instance disconnected.'));
    }

    public function destroy(string $key): RedirectResponse
    {
        $this->whatsapp->delete($key);

        return to_route('instances.index')->with('success', __('Instance deleted.'));
    }
}
