<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SelectsInstance;
use App\Services\WhatsApp\WhatsAppGateway;
use App\Support\CollectionPaginator;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LabelController extends Controller
{
    use SelectsInstance;

    public function index(Request $request, WhatsAppGateway $whatsapp): View
    {
        $instances = $whatsapp->instances();
        $selected = $this->selectedInstance($request, $instances);

        return view('labels.index', [
            'instances' => $instances,
            'selected' => $selected,
            'labels' => CollectionPaginator::paginate($selected ? $whatsapp->labels($selected->key) : collect()),
        ]);
    }
}
