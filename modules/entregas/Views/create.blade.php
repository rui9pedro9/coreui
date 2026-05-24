@extends('base::layouts.app')

@section('title', 'Lacatoni | Nova Entrega')
@section('page_title', 'Nova entrega')
@section('page_subtitle', 'Expedicao e acompanhamento')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.entregas.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <form method="POST" action="{{ route('lacatoni.entregas.store') }}">
      @csrf
      <div class="form-grid">
        <div>
          <label for="encomenda_id">Encomenda</label>
          <select id="encomenda_id" name="encomenda_id">
            <option value="">Selecionar encomenda</option>
            @foreach($encomendas as $encomenda)
              <option value="{{ $encomenda->id }}" @selected(old('encomenda_id') == $encomenda->id)>
                {{ $encomenda->codigo }}
              </option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="transportadora">Transportadora</label>
          <input id="transportadora" name="transportadora" type="text" value="{{ old('transportadora') }}">
        </div>
        <div>
          <label for="tracking">Codigo de tracking</label>
          <input id="tracking" name="tracking" type="text" value="{{ old('tracking') }}">
        </div>
        <div>
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            <option value="A preparar">A preparar</option>
            <option value="Expedida">Expedida</option>
            <option value="Entregue">Entregue</option>
          </select>
        </div>
        <div>
          <label for="data_envio">Data envio</label>
          <input id="data_envio" name="data_envio" type="date" value="{{ old('data_envio') }}">
        </div>
        <div>
          <label for="data_entrega_prevista">Entrega prevista</label>
          <input id="data_entrega_prevista" name="data_entrega_prevista" type="date" value="{{ old('data_entrega_prevista') }}">
        </div>
      </div>
      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar entrega</button>
      </div>
    </form>
  </div>
@endsection
