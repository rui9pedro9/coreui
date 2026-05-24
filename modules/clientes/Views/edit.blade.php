@extends('base::layouts.app')

@section('title', 'Lacatoni | Editar Cliente')
@section('page_title', 'Editar cliente')
@section('page_subtitle', 'Atualizar dados comerciais')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.clientes.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <form method="POST" action="{{ route('lacatoni.clientes.update', $cliente) }}">
      @csrf
      @method('PUT')
      <div class="form-grid">
        <div>
          <label for="nome">Nome</label>
          <input id="nome" name="nome" type="text" value="{{ old('nome', $cliente->nome) }}" required>
        </div>
        <div>
          <label for="nif">NIF</label>
          <input id="nif" name="nif" type="text" value="{{ old('nif', $cliente->nif) }}">
        </div>
        <div>
          <label for="email">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email', $cliente->email) }}">
        </div>
        <div>
          <label for="telefone">Telefone</label>
          <input id="telefone" name="telefone" type="text" value="{{ old('telefone', $cliente->telefone) }}">
        </div>
        <div>
          <label for="morada">Morada</label>
          <input id="morada" name="morada" type="text" value="{{ old('morada', $cliente->morada) }}">
        </div>
        <div>
          <label for="cidade">Cidade</label>
          <input id="cidade" name="cidade" type="text" value="{{ old('cidade', $cliente->cidade) }}">
        </div>
        <div>
          <label for="pais">Pais</label>
          <input id="pais" name="pais" type="text" value="{{ old('pais', $cliente->pais) }}">
        </div>
      </div>
      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar alteracoes</button>
      </div>
    </form>
  </div>
@endsection
