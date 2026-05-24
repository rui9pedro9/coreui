@extends('base::layouts.app')

@section('title', 'Lacatoni | Editar Role')
@section('page_title', 'Editar role')
@section('page_subtitle', 'Atualizar perfil de acesso')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.admin.roles.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <form method="POST" action="{{ route('lacatoni.admin.roles.update', $role) }}">
      @csrf
      @method('PUT')
      <div class="form-grid">
        <div>
          <label for="name">Nome</label>
          <input id="name" name="name" type="text" value="{{ old('name', $role->name) }}" required>
        </div>
      </div>
      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar alteracoes</button>
      </div>
    </form>
  </div>
@endsection
