<?php

use Illuminate\Support\Facades\DB;

if (!function_exists('hasPermission')) {
    function hasPermission($route_name) {
        $userId = session('userId');
        
        if (!$userId) return false;

        $user = DB::table('admins')->where('id', $userId)->first();
        
        if (!$user) return false;
        
        if ($user->id == 1 || $user->role_id == 1) {
            return true;
        }

        $userPerms = DB::table('admin_permissions')
                    ->where('admin_id', $user->id)
                    ->pluck('route_name')
                    ->toArray();

        if (count($userPerms) > 0) {
            return in_array($route_name, $userPerms);
        }

        if ($user->role_id) {
            $rolePerms = DB::table('role_permissions')
                        ->where('role_id', $user->role_id)
                        ->pluck('route_name')
                        ->toArray();
                        
            return in_array($route_name, $rolePerms);
        }

        return false;
    }
}