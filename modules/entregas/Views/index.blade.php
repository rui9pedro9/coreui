@extends('base::layouts.app')

@section('title', 'Lacatoni | Entregas')
@section('page_title', 'Entregas')
@section('page_subtitle', 'Expedicao e rastreios')

@section('page_actions')
  <a class="btn btn-primary" href="{{ route('lacatoni.entregas.create') }}">Nova entrega</a>
@endsection

@section('content')
  <div class="card" style="margin-bottom: 18px;">
    <form method="GET" action="{{ route('lacatoni.entregas.index') }}">
      <div class="form-grid">
        <div>
          <label for="tracking">Tracking</label>
          <input id="tracking" name="tracking" type="text" value="{{ request('tracking') }}">
        </div>
        <div>
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            <option value="">Todos</option>
            @foreach(['A preparar','Expedida','Entregue'] as $estado)
              <option value="{{ $estado }}" @selected(request('estado') === $estado)>{{ $estado }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="encomenda_id">Encomenda</label>
          <select id="encomenda_id" name="encomenda_id">
            <option value="">Todas</option>
            @foreach($encomendas as $encomenda)
              <option value="{{ $encomenda->id }}" @selected(request('encomenda_id') == $encomenda->id)>{{ $encomenda->codigo }}</option>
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
    <table class="table" aria-label="Lista de entregas">
      <thead>
        <tr>
          <th>Encomenda</th>
          <th>Transportadora</th>
          <th>Tracking</th>
          <th>Estado</th>
          <th>Envio</th>
          <th>Acao</th>
        </tr>
      </thead>
      <tbody>
        @forelse($entregas as $entrega)
          <tr>
            <td>{{ $entrega->encomenda->codigo ?? '-' }}</td>
            <td>{{ $entrega->transportadora ?? '-' }}</td>
            <td>{{ $entrega->tracking ?? '-' }}</td>
            <td><span class="badge">{{ $entrega->estado }}</span></td>
            <td>{{ optional($entrega->data_envio)->format('d/m/Y') }}</td>
            <td>
              <a class="btn btn-secondary" href="{{ route('lacatoni.entregas.edit', $entrega) }}">Editar</a>
              <form method="POST" action="{{ route('lacatoni.entregas.destroy', $entrega) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-secondary" type="submit">Apagar</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6">Sem entregas registadas.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
