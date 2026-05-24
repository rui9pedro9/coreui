<?php

namespace Modules\encomendas\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Encomenda;
use App\Models\EncomendaAnexo;
use App\Models\EncomendaEstado;
use App\Models\EncomendaItem;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EncomendaController extends Controller
{
    public function index()
    {
        $query = Encomenda::with('cliente')->latest();

        if (request()->filled('codigo')) {
            $query->where('codigo', 'like', '%' . request('codigo') . '%');
        }

        if (request()->filled('estado')) {
            $query->where('estado', request('estado'));
        }

        if (request()->filled('cliente_id')) {
            $query->where('cliente_id', request('cliente_id'));
        }

        $encomendas = $query->get();
        $clientes = Cliente::orderBy('nome')->get();

        return view('encomendas::index', compact('encomendas', 'clientes'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('nome')->get();
        $produtos = Produto::orderBy('nome')->get();

        return view('encomendas::create', compact('clientes', 'produtos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'codigo' => 'required|string|max:50|unique:encomendas,codigo',
            'cliente_id' => 'required|exists:clientes,id',
            'data_encomenda' => 'required|date',
            'data_entrega_prevista' => 'nullable|date',
            'estado' => 'nullable|string|max:50',
            'observacoes' => 'nullable|string',
            'produto_id' => 'nullable|exists:produtos,id',
            'quantidade' => 'nullable|numeric|min:0',
            'preco_unitario' => 'nullable|numeric|min:0',
        ]);

        $estado = $data['estado'] ?? 'Recebida';
        $totalEstimado = null;

        if (!empty($data['quantidade']) && !empty($data['preco_unitario'])) {
            $totalEstimado = $data['quantidade'] * $data['preco_unitario'];
        }

        $encomenda = Encomenda::create([
            'codigo' => $data['codigo'],
            'cliente_id' => $data['cliente_id'],
            'data_encomenda' => $data['data_encomenda'],
            'data_entrega_prevista' => $data['data_entrega_prevista'] ?? null,
            'estado' => $estado,
            'total_estimado' => $totalEstimado,
            'observacoes' => $data['observacoes'] ?? null,
        ]);

        if (!empty($data['produto_id'])) {
            EncomendaItem::create([
                'encomenda_id' => $encomenda->id,
                'produto_id' => $data['produto_id'],
                'quantidade' => $data['quantidade'] ?? null,
                'preco_unitario' => $data['preco_unitario'] ?? null,
            ]);
        }

        EncomendaEstado::create([
            'encomenda_id' => $encomenda->id,
            'estado' => $estado,
            'observacoes' => 'Criada no sistema',
            'created_at' => now(),
        ]);

        return redirect()->route('lacatoni.encomendas.index');
    }

    public function edit(Encomenda $encomenda)
    {
        $clientes = Cliente::orderBy('nome')->get();
        $produtos = Produto::orderBy('nome')->get();
        $encomenda->load('itens');

        return view('encomendas::edit', compact('encomenda', 'clientes', 'produtos'));
    }

    public function update(Request $request, Encomenda $encomenda)
    {
        $data = $request->validate([
            'codigo' => 'required|string|max:50|unique:encomendas,codigo,' . $encomenda->id,
            'cliente_id' => 'required|exists:clientes,id',
            'data_encomenda' => 'required|date',
            'data_entrega_prevista' => 'nullable|date',
            'estado' => 'nullable|string|max:50',
            'observacoes' => 'nullable|string',
            'produto_id' => 'nullable|exists:produtos,id',
            'quantidade' => 'nullable|numeric|min:0',
            'preco_unitario' => 'nullable|numeric|min:0',
        ]);

        $estado = $data['estado'] ?? $encomenda->estado;
        $totalEstimado = $encomenda->total_estimado;

        if (!empty($data['quantidade']) && !empty($data['preco_unitario'])) {
            $totalEstimado = $data['quantidade'] * $data['preco_unitario'];
        }

        $encomenda->update([
            'codigo' => $data['codigo'],
            'cliente_id' => $data['cliente_id'],
            'data_encomenda' => $data['data_encomenda'],
            'data_entrega_prevista' => $data['data_entrega_prevista'] ?? null,
            'estado' => $estado,
            'total_estimado' => $totalEstimado,
            'observacoes' => $data['observacoes'] ?? null,
        ]);

        if (!empty($data['produto_id'])) {
            $item = $encomenda->itens()->first();
            if ($item) {
                $item->update([
                    'produto_id' => $data['produto_id'],
                    'quantidade' => $data['quantidade'] ?? null,
                    'preco_unitario' => $data['preco_unitario'] ?? null,
                ]);
            } else {
                EncomendaItem::create([
                    'encomenda_id' => $encomenda->id,
                    'produto_id' => $data['produto_id'],
                    'quantidade' => $data['quantidade'] ?? null,
                    'preco_unitario' => $data['preco_unitario'] ?? null,
                ]);
            }
        }

        return redirect()->route('lacatoni.encomendas.index');
    }

    public function destroy(Encomenda $encomenda)
    {
        $encomenda->delete();

        return redirect()->route('lacatoni.encomendas.index');
    }

    public function estado(Encomenda $encomenda)
    {
        $encomenda->load('cliente', 'anexos');
        $estados = $encomenda->estados()->latest('created_at')->get();

        return view('encomendas::estado', compact('encomenda', 'estados'));
    }

    public function storeEstado(Request $request, Encomenda $encomenda)
    {
        $data = $request->validate([
            'estado' => 'required|string|max:50',
            'observacoes' => 'nullable|string|max:255',
        ]);

        EncomendaEstado::create([
            'encomenda_id' => $encomenda->id,
            'estado' => $data['estado'],
            'observacoes' => $data['observacoes'] ?? null,
            'created_at' => now(),
        ]);

        $encomenda->update(['estado' => $data['estado']]);

        return redirect()->route('lacatoni.encomendas.estado', $encomenda);
    }

    public function addAnexo(Request $request, Encomenda $encomenda)
    {
        $data = $request->validate([
            'ficheiro' => 'required|file|max:10240',
        ]);

        $file = $data['ficheiro'];
        $path = $file->store('encomendas/' . $encomenda->id, 'public');

        EncomendaAnexo::create([
            'encomenda_id' => $encomenda->id,
            'nome' => $file->getClientOriginalName(),
            'caminho' => $path,
            'mime' => $file->getClientMimeType(),
            'tamanho' => $file->getSize(),
            'created_at' => now(),
        ]);

        return redirect()->route('lacatoni.encomendas.estado', $encomenda);
    }

    public function deleteAnexo(Encomenda $encomenda, EncomendaAnexo $anexo)
    {
        if ($anexo->encomenda_id !== $encomenda->id) {
            return redirect()->route('lacatoni.encomendas.estado', $encomenda);
        }

        Storage::disk('public')->delete($anexo->caminho);
        $anexo->delete();

        return redirect()->route('lacatoni.encomendas.estado', $encomenda);
    }
}
