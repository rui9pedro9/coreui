<?php

namespace Modules\admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RolesController extends Controller
{
    public function index()
    {
        $roles = Role::orderBy('name')->get();

        return view('admin::roles.index', compact('roles'));
    }

    public function create()
    {
        return view('admin::roles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:80|unique:roles,name',
        ]);

        Role::create(['name' => $data['name']]);

        return redirect()->route('lacatoni.admin.roles.index');
    }

    public function edit(Role $role)
    {
        return view('admin::roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'name' => 'required|string|max:80|unique:roles,name,' . $role->id,
        ]);

        $role->update(['name' => $data['name']]);

        return redirect()->route('lacatoni.admin.roles.index');
    }

    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()->route('lacatoni.admin.roles.index');
    }
}
