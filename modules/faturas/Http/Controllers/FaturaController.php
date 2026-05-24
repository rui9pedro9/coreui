<?php

namespace Modules\faturas\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Encomenda;
use App\Models\Fatura;
use Illuminate\Http\Request;

class FaturaController extends Controller
{
    public function index()
    {
        $query = Fatura::with('encomenda')->latest();

        if (request()->filled('numero')) {
            $query->where('numero', 'like', '%' . request('numero') . '%');
        }

        if (request()->filled('estado')) {
            $query->where('estado', request('estado'));
        }

        if (request()->filled('encomenda_id')) {
            $query->where('encomenda_id', request('encomenda_id'));
        }

        $faturas = $query->get();
        $encomendas = Encomenda::orderBy('codigo')->get();

        return view('faturas::index', compact('faturas', 'encomendas'));
    }

    public function create()
    {
        $encomendas = Encomenda::orderBy('codigo')->get();

        return view('faturas::create', compact('encomendas'));
    }

    public function edit(Fatura $fatura)
    {
        $encomendas = Encomenda::orderBy('codigo')->get();

        return view('faturas::edit', compact('fatura', 'encomendas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'numero' => 'required|string|max:80',
            'encomenda_id' => 'nullable|exists:encomendas,id',
            'data_emissao' => 'nullable|date',
            'data_vencimento' => 'nullable|date',
            'total' => 'nullable|numeric|min:0',
            'estado' => 'nullable|string|max:40',
        ]);

        Fatura::create($data);

        return redirect()->route('lacatoni.faturas.index');
    }

    public function update(Request $request, Fatura $fatura)
    {
        $data = $request->validate([
            'numero' => 'required|string|max:80',
            'encomenda_id' => 'nullable|exists:encomendas,id',
            'data_emissao' => 'nullable|date',
            'data_vencimento' => 'nullable|date',
            'total' => 'nullable|numeric|min:0',
            'estado' => 'nullable|string|max:40',
        ]);

        $fatura->update($data);

        return redirect()->route('lacatoni.faturas.index');
    }

    public function destroy(Fatura $fatura)
    {
        $fatura->delete();

        return redirect()->route('lacatoni.faturas.index');
    }
}
