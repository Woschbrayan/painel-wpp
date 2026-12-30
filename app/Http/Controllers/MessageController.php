<?php

namespace App\Http\Controllers;

use App\Enums\MessageType;
use App\Http\Requests\SendMessageRequest;
use App\Services\WhatsApp\WhatsAppGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function create(WhatsAppGateway $whatsapp): View
    {
        return view('messages.create', [
            'instances' => $whatsapp->instances(),
            'types' => MessageType::cases(),
        ]);
    }

    public function store(SendMessageRequest $request, WhatsAppGateway $whatsapp): RedirectResponse
    {
        $message = $request->toMessage();
        $whatsapp->send($message);

        return to_route('messages.create', ['instance' => $message->instance])->with('success', match ($message->type) {
            MessageType::Presence => __('Presence updated.'),
            MessageType::Seen => __('Conversation marked as read.'),
            default => __('Message accepted by the WhatsApp API.'),
        });
    }
}
