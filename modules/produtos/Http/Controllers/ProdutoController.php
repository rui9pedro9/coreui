<?php

namespace Modules\produtos\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function index()
    {
        $query = Produto::query()->orderBy('nome');

        if (request()->filled('q')) {
            $q = request('q');
            $query->where(function ($builder) use ($q) {
                $builder->where('nome', 'like', '%' . $q . '%')
                    ->orWhere('sku', 'like', '%' . $q . '%')
                    ->orWhere('categoria', 'like', '%' . $q . '%');
            });
        }

        $produtos = $query->get();

        return view('produtos::index', compact('produtos'));
    }

    public function create()
    {
        return view('produtos::create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:150',
            'sku' => 'nullable|string|max:80',
            'categoria' => 'nullable|string|max:100',
            'cor' => 'nullable|string|max:60',
            'largura_cm' => 'nullable|integer|min:0',
            'gramagem_gsm' => 'nullable|integer|min:0',
            'preco_unitario' => 'nullable|numeric|min:0',
        ]);

        Produto::create($data);

        return redirect()->route('lacatoni.produtos.index');
    }

    public function edit(Produto $produto)
    {
        return view('produtos::edit', compact('produto'));
    }

    public function update(Request $request, Produto $produto)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:150',
            'sku' => 'nullable|string|max:80',
            'categoria' => 'nullable|string|max:100',
            'cor' => 'nullable|string|max:60',
            'largura_cm' => 'nullable|integer|min:0',
            'gramagem_gsm' => 'nullable|integer|min:0',
            'preco_unitario' => 'nullable|numeric|min:0',
        ]);

        $produto->update($data);

        return redirect()->route('lacatoni.produtos.index');
    }

    public function destroy(Produto $produto)
    {
        $produto->delete();

        return redirect()->route('lacatoni.produtos.index');
    }
}
