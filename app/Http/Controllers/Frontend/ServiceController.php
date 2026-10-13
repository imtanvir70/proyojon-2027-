<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index(Request $request, $type = 'police')
    {
        $titleEn = ucfirst(str_replace('_', ' ', $type));
        $titleBn = match($type) {
            'police' => 'পুলিশ',
            'ambulance' => 'অ্যাম্বুলেন্স',
            'fire_service' => 'ফায়ার সার্ভিস',
            'hospital' => 'হাসপাতাল',
            'pharmacy' => 'ফার্মেসি',
            'blood_donor' => 'রক্তদাতা',
            default => $titleEn
        };

        $services = DB::table('emergency_services')
            ->where('type', $type)
            ->where('is_active', 1)
            ->when($request->search, function($q) use ($request) {
                $q->where(function($sub) use ($request) {
                    $sub->where('name_en', 'like', '%'.$request->search.'%')
                       ->orWhere('name_bn', 'like', '%'.$request->search.'%')
                       ->orWhere('address', 'like', '%'.$request->search.'%')
                       ->orWhere('phone', 'like', '%'.$request->search.'%');
                });
            })
            ->orderBy('name_en', 'asc')
            ->get();

        return view('frontend.services', compact('services', 'type', 'titleEn', 'titleBn'));
    }
}