@extends('base::layouts.app')

@section('title', 'Lacatoni | Estado da Encomenda')
@section('page_title', 'Estado da encomenda')
@section('page_subtitle', 'Consulta rapida e tracking interno')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.encomendas.index') }}">Ver encomendas</a>
@endsection

@section('content')
  <div class="card">
    <form method="GET" action="{{ route('lacatoni.estado') }}" style="margin-bottom: 16px;">
      <div class="form-grid">
        <div>
          <label for="codigo">Codigo da encomenda</label>
          <input id="codigo" name="codigo" type="text" value="{{ request('codigo') }}" placeholder="EX: ENC-2024-045">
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
        <div style="align-self: end;">
          <button class="btn btn-primary" type="submit">Pesquisar</button>
        </div>
      </div>
    </form>

    <table class="table" aria-label="Estado das encomendas">
      <thead>
        <tr>
          <th>Codigo</th>
          <th>Cliente</th>
          <th>Estado</th>
          <th>Ultima atualizacao</th>
        </tr>
      </thead>
      <tbody>
        @forelse($encomendas as $encomenda)
          <tr>
            <td>{{ $encomenda->codigo }}</td>
            <td>{{ $encomenda->cliente->nome ?? 'Sem cliente' }}</td>
            <td><span class="badge">{{ $encomenda->estado }}</span></td>
            <td>{{ optional($encomenda->updated_at)->format('d/m/Y H:i') }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="4">Sem resultados para a pesquisa.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
