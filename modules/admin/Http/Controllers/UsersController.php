<?php

namespace Modules\admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UsersController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('name')->get();

        return view('admin::users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();
        $menuPermissions = $this->menuPermissions();

        return view('admin::users.create', compact('roles', 'menuPermissions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6',
            'roles' => 'array',
            'roles.*' => 'exists:roles,name',
            'permissions' => 'array',
            'permissions.*' => 'string',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        if (!empty($data['roles'])) {
            $user->syncRoles($data['roles']);
        }

        $permissions = $this->menuPermissions();
        $selected = array_intersect(array_keys($permissions), $data['permissions'] ?? []);
        $this->ensurePermissionsExist($permissions);
        $user->syncPermissions($selected);

        return redirect()->route('lacatoni.admin.users.index');
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();
        $menuPermissions = $this->menuPermissions();
        $this->ensurePermissionsExist($menuPermissions);

        return view('admin::users.edit', compact('user', 'roles', 'menuPermissions'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'roles' => 'array',
            'roles.*' => 'exists:roles,name',
            'permissions' => 'array',
            'permissions.*' => 'string',
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);
        $user->syncRoles($data['roles'] ?? []);
        $permissions = $this->menuPermissions();
        $selected = array_intersect(array_keys($permissions), $data['permissions'] ?? []);
        $this->ensurePermissionsExist($permissions);
        $user->syncPermissions($selected);

        return redirect()->route('lacatoni.admin.users.index');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('lacatoni.admin.users.index');
    }

    private function menuPermissions(): array
    {
        return [
            'menu.painel' => 'Painel',
            'menu.encomendas' => 'Encomendas',
            'menu.estado' => 'Estado da encomenda',
            'menu.producao' => 'Producao',
            'menu.entregas' => 'Entregas',
            'menu.clientes' => 'Clientes',
            'menu.produtos' => 'Produtos & Tecidos',
            'menu.faturas' => 'Faturas',
            'menu.admin.users' => 'Admin - Utilizadores',
            'menu.admin.roles' => 'Admin - Roles',
        ];
    }

    private function ensurePermissionsExist(array $permissions): void
    {
        foreach (array_keys($permissions) as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}
