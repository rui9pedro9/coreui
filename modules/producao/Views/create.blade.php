@extends('base::layouts.app')

@section('title', 'Lacatoni | Nova Producao')
@section('page_title', 'Nova ordem de producao')
@section('page_subtitle', 'Planeamento interno da fabrica')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.producao.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <form method="POST" action="{{ route('lacatoni.producao.store') }}">
      @csrf
      <div class="form-grid">
        <div>
          <label for="referencia">Referencia</label>
          <input id="referencia" name="referencia" type="text" value="{{ old('referencia') }}" required>
        </div>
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
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            <option value="Agendada">Agendada</option>
            <option value="Em curso">Em curso</option>
            <option value="Pausa tecnica">Pausa tecnica</option>
            <option value="Concluida">Concluida</option>
          </select>
        </div>
        <div>
          <label for="data_inicio">Data inicio</label>
          <input id="data_inicio" name="data_inicio" type="date" value="{{ old('data_inicio') }}">
        </div>
        <div>
          <label for="data_fim_prevista">Fim previsto</label>
          <input id="data_fim_prevista" name="data_fim_prevista" type="date" value="{{ old('data_fim_prevista') }}">
        </div>
      </div>
      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar ordem</button>
      </div>
    </form>
  </div>
@endsection
