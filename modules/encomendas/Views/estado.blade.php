@extends('base::layouts.app')

@section('title', 'Lacatoni | Estado da Encomenda')
@section('page_title', 'Estado da encomenda')
@section('page_subtitle', 'Linha temporal do pedido')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.encomendas.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <h3>{{ $encomenda->codigo }} - {{ $encomenda->cliente->nome ?? 'Sem cliente' }}</h3>
    <p>Estado atual: <span class="badge">{{ $encomenda->estado }}</span></p>

    <table class="table" aria-label="Historico de estados">
      <thead>
        <tr>
          <th>Estado</th>
          <th>Observacoes</th>
          <th>Data</th>
        </tr>
      </thead>
      <tbody>
        @forelse($estados as $estado)
          <tr>
            <td>{{ $estado->estado }}</td>
            <td>{{ $estado->observacoes ?? '-' }}</td>
            <td>{{ $estado->created_at->format('d/m/Y H:i') }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="3">Sem estados registados.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="card" style="margin-top: 20px;">
    <h3>Atualizar estado</h3>
    <form method="POST" action="{{ route('lacatoni.encomendas.estado.store', $encomenda) }}">
      @csrf
      <div class="form-grid">
        <div>
          <label for="estado">Estado</label>
          <select id="estado" name="estado" required>
            <option value="Recebida">Recebida</option>
            <option value="Em producao">Em producao</option>
            <option value="Controlo de qualidade">Controlo de qualidade</option>
            <option value="Em expedicao">Em expedicao</option>
            <option value="Entregue">Entregue</option>
          </select>
        </div>
        <div>
          <label for="observacoes">Observacoes</label>
          <input id="observacoes" name="observacoes" type="text" value="{{ old('observacoes') }}">
        </div>
      </div>
      <div style="margin-top: 16px;">
        <button class="btn btn-primary" type="submit">Atualizar estado</button>
      </div>
    </form>
  </div>

  <div class="card" style="margin-top: 20px;">
    <h3>Anexos</h3>
    <form method="POST" action="{{ route('lacatoni.encomendas.anexos.store', $encomenda) }}" enctype="multipart/form-data">
      @csrf
      <div class="form-grid">
        <div>
          <label for="ficheiro">Ficheiro</label>
          <input id="ficheiro" name="ficheiro" type="file" required>
        </div>
        <div style="align-self: end;">
          <button class="btn btn-primary" type="submit">Carregar anexo</button>
        </div>
      </div>
    </form>

    <table class="table" aria-label="Anexos da encomenda" style="margin-top: 14px;">
      <thead>
        <tr>
          <th>Nome</th>
          <th>Tipo</th>
          <th>Tamanho</th>
          <th>Data</th>
          <th>Acao</th>
        </tr>
      </thead>
      <tbody>
        @forelse($encomenda->anexos as $anexo)
          <tr>
            <td>{{ $anexo->nome }}</td>
            <td>{{ $anexo->mime ?? '-' }}</td>
            <td>{{ $anexo->tamanho ? number_format($anexo->tamanho / 1024, 1, ',', '.') . ' KB' : '-' }}</td>
            <td>{{ optional($anexo->created_at)->format('d/m/Y H:i') }}</td>
            <td>
              <a class="btn btn-secondary" href="{{ asset('storage/' . $anexo->caminho) }}" target="_blank">Abrir</a>
              <form method="POST" action="{{ route('lacatoni.encomendas.anexos.destroy', [$encomenda, $anexo]) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-secondary" type="submit">Remover</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5">Sem anexos.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
