@extends('base::layouts.app')

@section('title', 'Lacatoni | Utilizadores')
@section('page_title', 'Utilizadores')
@section('page_subtitle', 'Gestao de contas e acessos')

@section('page_actions')
  <a class="btn btn-primary" href="{{ route('lacatoni.admin.users.create') }}">Novo utilizador</a>
@endsection

@section('content')
  <div class="card">
    <table class="table" aria-label="Lista de utilizadores">
      <thead>
        <tr>
          <th>Nome</th>
          <th>Email</th>
          <th>Roles</th>
          <th>Acao</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users as $user)
          <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->roles->pluck('name')->implode(', ') ?: '-' }}</td>
            <td>
              <a class="btn btn-secondary" href="{{ route('lacatoni.admin.users.edit', $user) }}">Editar</a>
              <form method="POST" action="{{ route('lacatoni.admin.users.destroy', $user) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-secondary" type="submit">Apagar</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4">Sem utilizadores registados.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
