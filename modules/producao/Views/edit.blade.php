@extends('base::layouts.app')

@section('title', 'Lacatoni | Editar Producao')
@section('page_title', 'Editar ordem de producao')
@section('page_subtitle', 'Atualizar planeamento')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.producao.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <form method="POST" action="{{ route('lacatoni.producao.update', $producao) }}">
      @csrf
      @method('PUT')
      <div class="form-grid">
        <div>
          <label for="referencia">Referencia</label>
          <input id="referencia" name="referencia" type="text" value="{{ old('referencia', $producao->referencia) }}" required>
        </div>
        <div>
          <label for="encomenda_id">Encomenda</label>
          <select id="encomenda_id" name="encomenda_id">
            <option value="">Selecionar encomenda</option>
            @foreach($encomendas as $encomenda)
              <option value="{{ $encomenda->id }}" @selected(old('encomenda_id', $producao->encomenda_id) == $encomenda->id)>
                {{ $encomenda->codigo }}
              </option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            @foreach(['Agendada','Em curso','Pausa tecnica','Concluida'] as $estado)
              <option value="{{ $estado }}" @selected(old('estado', $producao->estado) === $estado)>{{ $estado }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="data_inicio">Data inicio</label>
          <input id="data_inicio" name="data_inicio" type="date" value="{{ old('data_inicio', optional($producao->data_inicio)->format('Y-m-d')) }}">
        </div>
        <div>
          <label for="data_fim_prevista">Fim previsto</label>
          <input id="data_fim_prevista" name="data_fim_prevista" type="date" value="{{ old('data_fim_prevista', optional($producao->data_fim_prevista)->format('Y-m-d')) }}">
        </div>
        <div>
          <label for="data_fim_real">Fim real</label>
          <input id="data_fim_real" name="data_fim_real" type="date" value="{{ old('data_fim_real', optional($producao->data_fim_real)->format('Y-m-d')) }}">
        </div>
      </div>
      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar alteracoes</button>
      </div>
    </form>
  </div>
@endsection
