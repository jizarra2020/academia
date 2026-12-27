<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Protected roles that cannot be deleted
     */
    protected array $protectedRoles = ['super-admin', 'admin'];

    /**
     * Check if user is super-admin
     */
    private function checkSuperAdmin()
    {
        if (! auth()->user()->hasRole('super-admin')) {
            abort(403, 'Solo el super-admin puede gestionar roles.');
        }
    }

    /**
     * Display a listing of roles.
     */
    public function index()
    {
        $this->checkSuperAdmin();

        $roles = Role::withCount('users', 'permissions')->get();
        $permissions = Permission::all()->groupBy(function ($permission) {
            // Group permissions by prefix (e.g., "users.create" -> "users")
            $parts = explode('.', $permission->name);

            return $parts[0] ?? 'general';
        });

        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    /**
     * Store a newly created role.
     */
    public function store(Request $request)
    {
        $this->checkSuperAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'name' => strtolower(str_replace(' ', '-', $validated['name'])),
            'guard_name' => 'web',
        ]);

        if (! empty($validated['permissions'])) {
            $permissions = Permission::whereIn('id', $validated['permissions'])->get();
            $role->syncPermissions($permissions);
        }

        return response()->json([
            'success' => true,
            'message' => 'Rol creado correctamente',
            'role' => $role->load('permissions'),
        ]);
    }

    /**
     * Update the specified role.
     */
    public function update(Request $request, Role $role)
    {
        $this->checkSuperAdmin();

        // Don't allow renaming protected roles
        if (in_array($role->name, $this->protectedRoles) && $request->name !== $role->name) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede renombrar este rol protegido',
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255|unique:roles,name,'.$role->id,
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        if (isset($validated['name'])) {
            $role->update([
                'name' => strtolower(str_replace(' ', '-', $validated['name'])),
            ]);
        }

        if (isset($validated['permissions'])) {
            $permissions = Permission::whereIn('id', $validated['permissions'])->get();
            $role->syncPermissions($permissions);
        }

        return response()->json([
            'success' => true,
            'message' => 'Rol actualizado correctamente',
            'role' => $role->fresh()->load('permissions'),
        ]);
    }

    /**
     * Remove the specified role.
     */
    public function destroy(Role $role)
    {
        $this->checkSuperAdmin();

        if (in_array($role->name, $this->protectedRoles)) {
            return response()->json([
                'success' => false,
                'message' => 'Este rol está protegido y no puede ser eliminado',
            ], 403);
        }

        // Check if role has users
        if ($role->users()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar un rol que tiene usuarios asignados',
            ], 400);
        }

        $role->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rol eliminado correctamente',
        ]);
    }

    /**
     * Get role details with permissions.
     */
    public function show(Role $role)
    {
        $this->checkSuperAdmin();

        return response()->json([
            'success' => true,
            'role' => $role->load('permissions'),
            'permission_ids' => $role->permissions->pluck('id'),
        ]);
    }
}
