@extends('base::layouts.app')

@section('title', 'Lacatoni | Editar Entrega')
@section('page_title', 'Editar entrega')
@section('page_subtitle', 'Atualizar tracking')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.entregas.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <form method="POST" action="{{ route('lacatoni.entregas.update', $entrega) }}">
      @csrf
      @method('PUT')
      <div class="form-grid">
        <div>
          <label for="encomenda_id">Encomenda</label>
          <select id="encomenda_id" name="encomenda_id">
            <option value="">Selecionar encomenda</option>
            @foreach($encomendas as $encomenda)
              <option value="{{ $encomenda->id }}" @selected(old('encomenda_id', $entrega->encomenda_id) == $encomenda->id)>
                {{ $encomenda->codigo }}
              </option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="transportadora">Transportadora</label>
          <input id="transportadora" name="transportadora" type="text" value="{{ old('transportadora', $entrega->transportadora) }}">
        </div>
        <div>
          <label for="tracking">Codigo de tracking</label>
          <input id="tracking" name="tracking" type="text" value="{{ old('tracking', $entrega->tracking) }}">
        </div>
        <div>
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            @foreach(['A preparar','Expedida','Entregue'] as $estado)
              <option value="{{ $estado }}" @selected(old('estado', $entrega->estado) === $estado)>{{ $estado }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="data_envio">Data envio</label>
          <input id="data_envio" name="data_envio" type="date" value="{{ old('data_envio', optional($entrega->data_envio)->format('Y-m-d')) }}">
        </div>
        <div>
          <label for="data_entrega_prevista">Entrega prevista</label>
          <input id="data_entrega_prevista" name="data_entrega_prevista" type="date" value="{{ old('data_entrega_prevista', optional($entrega->data_entrega_prevista)->format('Y-m-d')) }}">
        </div>
        <div>
          <label for="data_entrega">Data entrega</label>
          <input id="data_entrega" name="data_entrega" type="date" value="{{ old('data_entrega', optional($entrega->data_entrega)->format('Y-m-d')) }}">
        </div>
      </div>
      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar alteracoes</button>
      </div>
    </form>
  </div>
@endsection
