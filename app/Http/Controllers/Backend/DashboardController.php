<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $data['police'] = Schema::hasTable('police_stations') ? DB::table('police_stations')->count() : 0;
        $data['fire'] = Schema::hasTable('fire_services') ? DB::table('fire_services')->count() : 0;
        $data['ambulance'] = Schema::hasTable('ambulances') ? DB::table('ambulances')->count() : 0;
        $data['blood'] = Schema::hasTable('blood_donors') ? DB::table('blood_donors')->count() : 0;

        return view('backend.dashboard', $data);
    }
}