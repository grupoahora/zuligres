<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Http\Requests\RoleStoreRequest; // Importar el nuevo Request

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        $roles->load('permissions');
        $roles->load('users');
        $permissions = Permission::all();
        return Inertia::render('roles/Index', [
            'roles' => $roles,
            'allPermissions' => $permissions
        ]);
    }

    public function store(RoleStoreRequest $request): RedirectResponse
    {
        $role = Role::create($request->only('name'));
        $role->syncPermissions($request->input('permissions', []));

        return redirect()->route('cargos.index');
    }

    public function update(Request $request, Role $cargo) : RedirectResponse {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $cargo->id,
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $cargo->update($request->only('name'));
        $cargo->syncPermissions($request->input('permissions', []));
        
        return redirect()->route('cargos.index');
    }

    public function destroy(Request $request, Role $cargo): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $cargo->delete();

        return redirect()->route('cargos.index');
    }
}