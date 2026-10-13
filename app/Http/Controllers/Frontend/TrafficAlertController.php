<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrafficAlert;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class TrafficAlertController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $search = $request->query('search');

        $query = TrafficAlert::active()->with('user');

        if ($category && in_array($category, ['heavy_traffic', 'accident', 'road_blocked', 'waterlogging', 'vip_movement'])) {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('road_name', 'like', "%{$search}%")
                  ->orWhere('note', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $alerts = $query->orderBy('upvotes', 'desc')->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        $categoryCounts = [
            'all' => TrafficAlert::active()->count(),
            'heavy_traffic' => TrafficAlert::active()->where('category', 'heavy_traffic')->count(),
            'accident' => TrafficAlert::active()->where('category', 'accident')->count(),
            'road_blocked' => TrafficAlert::active()->where('category', 'road_blocked')->count(),
            'waterlogging' => TrafficAlert::active()->where('category', 'waterlogging')->count(),
            'vip_movement' => TrafficAlert::active()->where('category', 'vip_movement')->count(),
        ];

        return view('frontend.traffic.index', compact('alerts', 'categoryCounts', 'category', 'search'));
    }

    public function create()
    {
        return view('frontend.traffic.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category' => 'required|in:heavy_traffic,accident,road_blocked,waterlogging,vip_movement',
            'road_name' => 'required|string|max:255',
            'city' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:1000',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'expires_in_hours' => 'nullable|integer|min:1|max:24',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $hours = (int) ($request->input('expires_in_hours', 3));
        if ($hours < 1 || $hours > 24) $hours = 3;

        $alert = TrafficAlert::create([
            'user_id' => auth()->id() ?? session('user_id'),
            'category' => $request->category,
            'road_name' => $request->road_name,
            'city' => $request->input('city', 'Dhaka') ?: 'Dhaka',
            'note' => $request->note,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'upvotes' => 1,
            'status' => 'active',
            'expires_at' => Carbon::now()->addHours($hours),
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Traffic alert posted successfully!',
                'alert' => $alert,
                'redirect' => route('traffic.index'),
            ]);
        }

        return redirect()->route('traffic.index')->with('success', 'Traffic alert published successfully!');
    }

    public function upvote($id)
    {
        $alert = TrafficAlert::active()->findOrFail($id);
        $alert->increment('upvotes');

        return response()->json([
            'status' => 'success',
            'upvotes' => $alert->upvotes,
        ]);
    }

    public function clear($id)
    {
        $alert = TrafficAlert::findOrFail($id);
        $alert->update(['status' => 'cleared']);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Traffic alert marked as cleared.',
            ]);
        }

        return redirect()->back()->with('success', 'Traffic alert marked as cleared.');
    }
}

