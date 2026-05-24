<?php

namespace Modules\entregas\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Entrega;
use App\Models\Encomenda;
use Illuminate\Http\Request;

class EntregaController extends Controller
{
    public function index()
    {
        $query = Entrega::with('encomenda')->latest();

        if (request()->filled('tracking')) {
            $query->where('tracking', 'like', '%' . request('tracking') . '%');
        }

        if (request()->filled('estado')) {
            $query->where('estado', request('estado'));
        }

        if (request()->filled('encomenda_id')) {
            $query->where('encomenda_id', request('encomenda_id'));
        }

        $entregas = $query->get();
        $encomendas = Encomenda::orderBy('codigo')->get();

        return view('entregas::index', compact('entregas', 'encomendas'));
    }

    public function create()
    {
        $encomendas = Encomenda::orderBy('codigo')->get();

        return view('entregas::create', compact('encomendas'));
    }

    public function edit(Entrega $entrega)
    {
        $encomendas = Encomenda::orderBy('codigo')->get();

        return view('entregas::edit', compact('entrega', 'encomendas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'encomenda_id' => 'nullable|exists:encomendas,id',
            'transportadora' => 'nullable|string|max:100',
            'tracking' => 'nullable|string|max:120',
            'estado' => 'nullable|string|max:60',
            'data_envio' => 'nullable|date',
            'data_entrega_prevista' => 'nullable|date',
        ]);

        Entrega::create($data);

        return redirect()->route('lacatoni.entregas.index');
    }

    public function update(Request $request, Entrega $entrega)
    {
        $data = $request->validate([
            'encomenda_id' => 'nullable|exists:encomendas,id',
            'transportadora' => 'nullable|string|max:100',
            'tracking' => 'nullable|string|max:120',
            'estado' => 'nullable|string|max:60',
            'data_envio' => 'nullable|date',
            'data_entrega_prevista' => 'nullable|date',
            'data_entrega' => 'nullable|date',
        ]);

        $entrega->update($data);

        return redirect()->route('lacatoni.entregas.index');
    }

    public function destroy(Entrega $entrega)
    {
        $entrega->delete();

        return redirect()->route('lacatoni.entregas.index');
    }
}
