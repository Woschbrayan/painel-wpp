<?php

namespace App\Http\Controllers;

use App\Services\WhatsApp\WhatsAppGateway;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(WhatsAppGateway $whatsapp): View
    {
        $instances = $whatsapp->instances();
        $connected = $instances->where('connected', true)->count();

        return view('dashboard', [
            'instances' => $instances,
            'total' => $instances->count(),
            'connected' => $connected,
            'disconnected' => $instances->count() - $connected,
        ]);
    }
}
