@extends('base::layouts.app')

@section('title', 'Lacatoni | Encomendas')
@section('page_title', 'Encomendas')
@section('page_subtitle', 'Gestao de pedidos e prioridades')

@section('page_actions')
  <a class="btn btn-primary" href="{{ route('lacatoni.encomendas.create') }}">Criar encomenda</a>
@endsection

@section('content')
  <div class="card" style="margin-bottom: 18px;">
    <form method="GET" action="{{ route('lacatoni.encomendas.index') }}">
      <div class="form-grid">
        <div>
          <label for="codigo">Codigo</label>
          <input id="codigo" name="codigo" type="text" value="{{ request('codigo') }}">
        </div>
        <div>
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            <option value="">Todos</option>
            @foreach(['Recebida','Em producao','Controlo de qualidade','Em expedicao','Entregue'] as $estado)
              <option value="{{ $estado }}" @selected(request('estado') === $estado)>{{ $estado }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="cliente_id">Cliente</label>
          <select id="cliente_id" name="cliente_id">
            <option value="">Todos</option>
            @foreach($clientes as $cliente)
              <option value="{{ $cliente->id }}" @selected(request('cliente_id') == $cliente->id)>{{ $cliente->nome }}</option>
            @endforeach
          </select>
        </div>
        <div style="align-self: end;">
          <button class="btn btn-secondary" type="submit">Filtrar</button>
        </div>
      </div>
    </form>
  </div>

  <div class="card">
    <table class="table" aria-label="Lista de encomendas">
      <thead>
        <tr>
          <th>Codigo</th>
          <th>Cliente</th>
          <th>Estado</th>
          <th>Data encomenda</th>
          <th>Entrega prevista</th>
          <th>Acao</th>
        </tr>
      </thead>
      <tbody>
        @forelse($encomendas as $encomenda)
          <tr>
            <td>{{ $encomenda->codigo }}</td>
            <td>{{ $encomenda->cliente->nome ?? 'Sem cliente' }}</td>
            <td><span class="badge">{{ $encomenda->estado }}</span></td>
            <td>{{ optional($encomenda->data_encomenda)->format('d/m/Y') }}</td>
            <td>{{ optional($encomenda->data_entrega_prevista)->format('d/m/Y') }}</td>
            <td>
              <a class="btn btn-secondary" href="{{ route('lacatoni.encomendas.estado', $encomenda) }}">
                Estado
              </a>
              <a class="btn btn-secondary" href="{{ route('lacatoni.encomendas.edit', $encomenda) }}">
                Editar
              </a>
              <form method="POST" action="{{ route('lacatoni.encomendas.destroy', $encomenda) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-secondary" type="submit">Apagar</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6">Sem encomendas registadas.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
