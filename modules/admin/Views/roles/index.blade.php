@extends('base::layouts.app')

@section('title', 'Lacatoni | Roles')
@section('page_title', 'Roles')
@section('page_subtitle', 'Perfis de acesso')

@section('page_actions')
  <a class="btn btn-primary" href="{{ route('lacatoni.admin.roles.create') }}">Nova role</a>
@endsection

@section('content')
  <div class="card">
    <table class="table" aria-label="Lista de roles">
      <thead>
        <tr>
          <th>Nome</th>
          <th>Acao</th>
        </tr>
      </thead>
      <tbody>
        @forelse($roles as $role)
          <tr>
            <td>{{ $role->name }}</td>
            <td>
              <a class="btn btn-secondary" href="{{ route('lacatoni.admin.roles.edit', $role) }}">Editar</a>
              <form method="POST" action="{{ route('lacatoni.admin.roles.destroy', $role) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-secondary" type="submit">Apagar</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="2">Sem roles registadas.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
