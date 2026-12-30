<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SelectsInstance;
use App\Services\WhatsApp\WhatsAppGateway;
use App\Support\CollectionPaginator;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    use SelectsInstance;

    public function index(Request $request, WhatsAppGateway $whatsapp): View
    {
        $instances = $whatsapp->instances();
        $selected = $this->selectedInstance($request, $instances);

        return view('contacts.index', [
            'instances' => $instances,
            'selected' => $selected,
            'contacts' => CollectionPaginator::paginate($selected ? $whatsapp->contacts($selected->key) : collect()),
        ]);
    }
}
