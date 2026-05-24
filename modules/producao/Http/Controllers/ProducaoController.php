<?php

namespace Modules\producao\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Encomenda;
use App\Models\Producao;
use Illuminate\Http\Request;

class ProducaoController extends Controller
{
    public function index()
    {
        $query = Producao::with('encomenda')->latest();

        if (request()->filled('referencia')) {
            $query->where('referencia', 'like', '%' . request('referencia') . '%');
        }

        if (request()->filled('estado')) {
            $query->where('estado', request('estado'));
        }

        if (request()->filled('encomenda_id')) {
            $query->where('encomenda_id', request('encomenda_id'));
        }

        $producoes = $query->get();
        $encomendas = Encomenda::orderBy('codigo')->get();

        return view('producao::index', compact('producoes', 'encomendas'));
    }

    public function create()
    {
        $encomendas = Encomenda::orderBy('codigo')->get();

        return view('producao::create', compact('encomendas'));
    }

    public function edit(Producao $producao)
    {
        $encomendas = Encomenda::orderBy('codigo')->get();

        return view('producao::edit', compact('producao', 'encomendas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'referencia' => 'required|string|max:80',
            'encomenda_id' => 'nullable|exists:encomendas,id',
            'estado' => 'nullable|string|max:60',
            'data_inicio' => 'nullable|date',
            'data_fim_prevista' => 'nullable|date',
        ]);

        Producao::create($data);

        return redirect()->route('lacatoni.producao.index');
    }

    public function update(Request $request, Producao $producao)
    {
        $data = $request->validate([
            'referencia' => 'required|string|max:80',
            'encomenda_id' => 'nullable|exists:encomendas,id',
            'estado' => 'nullable|string|max:60',
            'data_inicio' => 'nullable|date',
            'data_fim_prevista' => 'nullable|date',
            'data_fim_real' => 'nullable|date',
        ]);

        $producao->update($data);

        return redirect()->route('lacatoni.producao.index');
    }

    public function destroy(Producao $producao)
    {
        $producao->delete();

        return redirect()->route('lacatoni.producao.index');
    }
}
