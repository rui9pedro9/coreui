@extends('base::layouts.app')

@section('title', 'Lacatoni | Editar Utilizador')
@section('page_title', 'Editar utilizador')
@section('page_subtitle', 'Atualizar dados e acessos')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.admin.users.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <div style="margin-bottom: 16px; display: flex; gap: 8px;">
      <button type="button" class="btn btn-secondary" data-tab="dados">Dados</button>
      <button type="button" class="btn btn-secondary" data-tab="acessos">Acessos</button>
    </div>
    <form method="POST" action="{{ route('lacatoni.admin.users.update', $user) }}">
      @csrf
      @method('PUT')
      <div class="form-grid" data-panel="dados">
        <div>
          <label for="name">Nome</label>
          <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
        </div>
        <div>
          <label for="email">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
        </div>
        <div>
          <label for="password">Nova password</label>
          <input id="password" name="password" type="password" placeholder="Deixar vazio para manter">
        </div>
      </div>
      <div class="form-grid" data-panel="acessos" style="display: none;">
        <div>
          <label for="roles">Roles</label>
          <select id="roles" name="roles[]" multiple style="min-height: 140px;">
            @php
              $selectedRoles = old('roles', $user->roles->pluck('name')->toArray());
            @endphp
            @foreach($roles as $role)
              <option value="{{ $role->name }}" {{ in_array($role->name, $selectedRoles, true) ? 'selected' : '' }}>
                {{ $role->name }}
              </option>
            @endforeach
          </select>
        </div>
        <div>
          <label>Menus permitidos</label>
          @php
            $selectedPerms = old('permissions', $user->permissions->pluck('name')->toArray());
          @endphp
          <div style="display: grid; gap: 8px;">
            @foreach($menuPermissions as $key => $label)
              <label style="font-size: 14px; text-transform: none; letter-spacing: 0; color: var(--ink);">
                <input type="checkbox" name="permissions[]" value="{{ $key }}" {{ in_array($key, $selectedPerms, true) ? 'checked' : '' }}>
                {{ $label }}
              </label>
            @endforeach
          </div>
        </div>
      </div>
      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar alteracoes</button>
      </div>
    </form>
  </div>
  <script>
    (function () {
      var buttons = document.querySelectorAll('[data-tab]');
      var panels = document.querySelectorAll('[data-panel]');
      function showTab(name) {
        panels.forEach(function (panel) {
          panel.style.display = panel.getAttribute('data-panel') === name ? '' : 'none';
        });
      }
      buttons.forEach(function (button) {
        button.addEventListener('click', function () {
          showTab(button.getAttribute('data-tab'));
        });
      });
      showTab('dados');
    })();
  </script>
@endsection
