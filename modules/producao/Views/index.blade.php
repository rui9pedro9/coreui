@extends('base::layouts.app')

@section('title', 'Lacatoni | Producao')
@section('page_title', 'Producao')
@section('page_subtitle', 'Ordens em fabricacao e prazos')

@section('page_actions')
  <a class="btn btn-primary" href="{{ route('lacatoni.producao.create') }}">Nova ordem</a>
@endsection

@section('content')
  <div class="card" style="margin-bottom: 18px;">
    <form method="GET" action="{{ route('lacatoni.producao.index') }}">
      <div class="form-grid">
        <div>
          <label for="referencia">Referencia</label>
          <input id="referencia" name="referencia" type="text" value="{{ request('referencia') }}">
        </div>
        <div>
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            <option value="">Todos</option>
            @foreach(['Agendada','Em curso','Pausa tecnica','Concluida'] as $estado)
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
    <table class="table" aria-label="Ordens de producao">
      <thead>
        <tr>
          <th>Referencia</th>
          <th>Encomenda</th>
          <th>Estado</th>
          <th>Inicio</th>
          <th>Fim previsto</th>
          <th>Acao</th>
        </tr>
      </thead>
      <tbody>
        @forelse($producoes as $producao)
          <tr>
            <td>{{ $producao->referencia }}</td>
            <td>{{ $producao->encomenda->codigo ?? '-' }}</td>
            <td><span class="badge">{{ $producao->estado }}</span></td>
            <td>{{ optional($producao->data_inicio)->format('d/m/Y') }}</td>
            <td>{{ optional($producao->data_fim_prevista)->format('d/m/Y') }}</td>
            <td>
              <a class="btn btn-secondary" href="{{ route('lacatoni.producao.edit', $producao) }}">Editar</a>
              <form method="POST" action="{{ route('lacatoni.producao.destroy', $producao) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-secondary" type="submit">Apagar</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6">Sem ordens de producao.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
