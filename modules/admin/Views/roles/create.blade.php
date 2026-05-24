@extends('base::layouts.app')

@section('title', 'Lacatoni | Nova Role')
@section('page_title', 'Nova role')
@section('page_subtitle', 'Criar perfil de acesso')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.admin.roles.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <form method="POST" action="{{ route('lacatoni.admin.roles.store') }}">
      @csrf
      <div class="form-grid">
        <div>
          <label for="name">Nome</label>
          <input id="name" name="name" type="text" value="{{ old('name') }}" required>
        </div>
      </div>
      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar role</button>
      </div>
    </form>
  </div>
@endsection
