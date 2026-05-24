<?php

namespace Modules\clientes\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $query = Cliente::query()->orderBy('nome');

        if (request()->filled('q')) {
            $q = request('q');
            $query->where(function ($builder) use ($q) {
                $builder->where('nome', 'like', '%' . $q . '%')
                    ->orWhere('nif', 'like', '%' . $q . '%')
                    ->orWhere('email', 'like', '%' . $q . '%');
            });
        }

        $clientes = $query->get();

        return view('clientes::index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes::create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:150',
            'nif' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'telefone' => 'nullable|string|max:50',
            'morada' => 'nullable|string|max:150',
            'cidade' => 'nullable|string|max:100',
            'pais' => 'nullable|string|max:80',
        ]);

        Cliente::create($data);

        return redirect()->route('lacatoni.clientes.index');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes::edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:150',
            'nif' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:150',
            'telefone' => 'nullable|string|max:50',
            'morada' => 'nullable|string|max:150',
            'cidade' => 'nullable|string|max:100',
            'pais' => 'nullable|string|max:80',
        ]);

        $cliente->update($data);

        return redirect()->route('lacatoni.clientes.index');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()->route('lacatoni.clientes.index');
    }
}
