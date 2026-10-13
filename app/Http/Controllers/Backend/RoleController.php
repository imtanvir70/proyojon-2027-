<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

class RoleController extends Controller
{
    public function index()
    {
        $roles = DB::table('roles')->get();
        $modules = DB::table('permissions')->get()->groupBy('module');
        
        $users = DB::table('admins')
                    ->leftJoin('roles', 'admins.role_id', '=', 'roles.id')
                    ->select('admins.*', 'roles.name as role_name')
                    ->orderBy('admins.id', 'desc')
                    ->get();

        return view('backend.roles.index', compact('roles', 'modules', 'users'));
    }

    public function store(Request $request)
    {
        $roleId = DB::table('roles')->insertGetId(['name' => $request->name, 'created_at' => now()]);
        
        if ($request->has('permissions')) {
            $data = [];
            foreach ($request->permissions as $route) {
                $data[] = ['role_id' => $roleId, 'route_name' => $route];
            }
            DB::table('role_permissions')->insert($data);
        }

        return response()->json(['status' => 200, 'message' => 'Role Created Successfully!']);
    }

    public function updateRole(Request $request)
    {
        DB::table('roles')->where('id', $request->role_id)->update(['name' => $request->name, 'updated_at' => now()]);
        return response()->json(['status' => 200, 'message' => 'Role Updated Successfully!']);
    }

    public function deleteRole(Request $request)
    {
        if ($request->role_id == 1) {
            return response()->json(['status' => 403, 'message' => 'Super Admin role cannot be deleted!']);
        }
        
        DB::table('roles')->where('id', $request->role_id)->delete();
        DB::table('role_permissions')->where('role_id', $request->role_id)->delete();
        DB::table('admins')->where('role_id', $request->role_id)->update(['role_id' => null]);
        
        return response()->json(['status' => 200, 'message' => 'Role Deleted Successfully!']);
    }

    public function storeUser(Request $request)
    {
        $adminId = DB::table('admins')->insertGetId([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($request->has('permissions')) {
            $data = [];
            foreach ($request->permissions as $route) {
                $data[] = ['admin_id' => $adminId, 'route_name' => $route];
            }
            DB::table('admin_permissions')->insert($data);
        }

        return response()->json(['status' => 200, 'message' => 'User Created Successfully!']);
    }

    public function editUser($id)
    {
        return response()->json(DB::table('admins')->where('id', $id)->first());
    }

    public function updateUser(Request $request)
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id ?: null,
            'updated_at' => now(),
        ];
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        DB::table('admins')->where('id', $request->user_id)->update($data);

        if ($request->filled('role_id')) {
            DB::table('admin_permissions')->where('admin_id', $request->user_id)->delete();
        }

        return response()->json(['status' => 200, 'message' => 'User Updated Successfully!']);
    }

    public function deleteUser(Request $request)
    {
        DB::table('admins')->where('id', $request->user_id)->delete();
        DB::table('admin_permissions')->where('admin_id', $request->user_id)->delete();
        return response()->json(['status' => 200, 'message' => 'User Deleted Successfully!']);
    }

    public function getPermissions($id)
    {
        return response()->json(DB::table('role_permissions')->where('role_id', $id)->pluck('route_name'));
    }

    public function updatePermissions(Request $request)
    {
        $roleId = $request->target_id;
        DB::table('role_permissions')->where('role_id', $roleId)->delete();
        
        if ($request->has('permissions')) {
            $data = [];
            foreach ($request->permissions as $route) {
                $data[] = ['role_id' => $roleId, 'route_name' => $route];
            }
            DB::table('role_permissions')->insert($data);
        }

        Cache::forget('role_perms_' . $roleId);
        return response()->json(['status' => 200, 'message' => 'Permissions Updated!']);
    }

    public function getUserPermissions($id)
    {
        return response()->json(DB::table('admin_permissions')->where('admin_id', $id)->pluck('route_name'));
    }

    public function updateUserPermissions(Request $request)
    {
        $adminId = $request->target_id;
        DB::table('admin_permissions')->where('admin_id', $adminId)->delete();
        
        if ($request->has('permissions')) {
            $data = [];
            foreach ($request->permissions as $route) {
                $data[] = ['admin_id' => $adminId, 'route_name' => $route];
            }
            DB::table('admin_permissions')->insert($data);
        }

        Cache::forget('user_perms_' . $adminId);
        return response()->json(['status' => 200, 'message' => 'User Permissions Updated!']);
    }

    public function syncRoutes()
    {
        DB::table('permissions')->truncate();
        $routes = Route::getRoutes();
        $excludedNames = ['login', 'loginProcess', 'register', 'registerProcess', 'logout', 'dashboard' , 'unauthorized'];

        foreach ($routes as $route) {
            $routeName = $route->getName();

            if ($routeName && !str_starts_with($routeName, 'ignition') && !str_starts_with($routeName, 'sanctum') && !str_starts_with($routeName, 'storage') && !in_array($routeName, $excludedNames)) {
                $module = ucfirst(explode('.', $routeName)[0]);
                DB::table('permissions')->updateOrInsert(
                    ['route_name' => $routeName],
                    ['module' => $module]
                );
            }
        }

        return response()->json(['status' => 200, 'message' => 'Routes Synced Successfully!']);
    }
}