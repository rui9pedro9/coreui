@extends('base::layouts.app')

@section('title', 'Lacatoni | Produtos')
@section('page_title', 'Produtos & Tecidos')
@section('page_subtitle', 'Catalogo de artigos e materias-primas')

@section('page_actions')
  <a class="btn btn-primary" href="{{ route('lacatoni.produtos.create') }}">Novo produto</a>
@endsection

@section('content')
  <div class="card" style="margin-bottom: 18px;">
    <form method="GET" action="{{ route('lacatoni.produtos.index') }}">
      <div class="form-grid">
        <div>
          <label for="q">Pesquisa</label>
          <input id="q" name="q" type="text" value="{{ request('q') }}" placeholder="Nome, SKU ou categoria">
        </div>
        <div style="align-self: end;">
          <button class="btn btn-secondary" type="submit">Filtrar</button>
        </div>
      </div>
    </form>
  </div>

  <div class="card">
    <table class="table" aria-label="Lista de produtos">
      <thead>
        <tr>
          <th>Nome</th>
          <th>SKU</th>
          <th>Categoria</th>
          <th>Preco</th>
          <th>Acao</th>
        </tr>
      </thead>
      <tbody>
        @forelse($produtos as $produto)
          <tr>
            <td>{{ $produto->nome }}</td>
            <td>{{ $produto->sku ?? '-' }}</td>
            <td>{{ $produto->categoria ?? '-' }}</td>
            <td>{{ number_format($produto->preco_unitario ?? 0, 2, ',', '.') }} €</td>
            <td>
              <a class="btn btn-secondary" href="{{ route('lacatoni.produtos.edit', $produto) }}">Editar</a>
              <form method="POST" action="{{ route('lacatoni.produtos.destroy', $produto) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-secondary" type="submit">Apagar</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5">Sem produtos registados.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
