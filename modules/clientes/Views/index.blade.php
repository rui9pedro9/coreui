@extends('base::layouts.app')

@section('title', 'Lacatoni | Clientes')
@section('page_title', 'Clientes')
@section('page_subtitle', 'Carteira e contactos comerciais')

@section('page_actions')
  <a class="btn btn-primary" href="{{ route('lacatoni.clientes.create') }}">Novo cliente</a>
@endsection

@section('content')
  <div class="card" style="margin-bottom: 18px;">
    <form method="GET" action="{{ route('lacatoni.clientes.index') }}">
      <div class="form-grid">
        <div>
          <label for="q">Pesquisa</label>
          <input id="q" name="q" type="text" value="{{ request('q') }}" placeholder="Nome, NIF ou email">
        </div>
        <div style="align-self: end;">
          <button class="btn btn-secondary" type="submit">Filtrar</button>
        </div>
      </div>
    </form>
  </div>

  <div class="card">
    <table class="table" aria-label="Lista de clientes">
      <thead>
        <tr>
          <th>Nome</th>
          <th>NIF</th>
          <th>Email</th>
          <th>Telefone</th>
          <th>Acao</th>
        </tr>
      </thead>
      <tbody>
        @forelse($clientes as $cliente)
          <tr>
            <td>{{ $cliente->nome }}</td>
            <td>{{ $cliente->nif ?? '-' }}</td>
            <td>{{ $cliente->email ?? '-' }}</td>
            <td>{{ $cliente->telefone ?? '-' }}</td>
            <td>
              <a class="btn btn-secondary" href="{{ route('lacatoni.clientes.edit', $cliente) }}">Editar</a>
              <form method="POST" action="{{ route('lacatoni.clientes.destroy', $cliente) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-secondary" type="submit">Apagar</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5">Sem clientes registados.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
