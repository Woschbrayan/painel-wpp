<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SelectsInstance;
use App\Services\WhatsApp\WhatsAppGateway;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WhatsAppProfileController extends Controller
{
    use SelectsInstance;

    public function show(Request $request, WhatsAppGateway $whatsapp): View
    {
        $instances = $whatsapp->instances();
        $selected = $this->selectedInstance($request, $instances);

        return view('whatsapp-profile.show', [
            'instances' => $instances,
            'selected' => $selected,
            'profile' => $selected ? $whatsapp->profile($selected->key) : null,
        ]);
    }
}
