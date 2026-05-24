<?php

namespace Modules\estado\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Encomenda;
use Illuminate\Http\Request;

class EstadoController extends Controller
{
    public function index(Request $request)
    {
        $query = Encomenda::with('cliente')->latest();

        if ($request->filled('codigo')) {
            $query->where('codigo', 'like', '%' . $request->codigo . '%');
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $encomendas = $query->take(50)->get();

        return view('estado::index', compact('encomendas'));
    }
}
