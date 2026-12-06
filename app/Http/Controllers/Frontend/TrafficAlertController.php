<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TrafficAlertController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $search = $request->query('search');

        $now = Carbon::now();
        $baseActive = fn () => DB::table('traffic_alerts')
            ->where('status', 'active')
            ->where('expires_at', '>', $now);

        $query = $baseActive();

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
        $alerts->getCollection()->transform(function ($row) {
            $row->created_at = $row->created_at ? Carbon::parse($row->created_at) : Carbon::now();
            return $row;
        });

        $rawCounts = $baseActive()
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->pluck('total', 'category')
            ->toArray();

        $categoryCounts = [
            'all' => array_sum($rawCounts),
            'heavy_traffic' => $rawCounts['heavy_traffic'] ?? 0,
            'accident' => $rawCounts['accident'] ?? 0,
            'road_blocked' => $rawCounts['road_blocked'] ?? 0,
            'waterlogging' => $rawCounts['waterlogging'] ?? 0,
            'vip_movement' => $rawCounts['vip_movement'] ?? 0,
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

        $now = Carbon::now();
        $alertId = DB::table('traffic_alerts')->insertGetId([
            'user_id' => auth()->id() ?? session('user_id'),
            'category' => $request->category,
            'road_name' => $request->road_name,
            'city' => $request->input('city', 'Dhaka') ?: 'Dhaka',
            'note' => $request->note,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'upvotes' => 1,
            'status' => 'active',
            'expires_at' => $now->copy()->addHours($hours),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $alert = DB::table('traffic_alerts')->where('id', $alertId)->first();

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
        $alert = DB::table('traffic_alerts')
            ->where('id', $id)
            ->where('status', 'active')
            ->where('expires_at', '>', Carbon::now())
            ->first();
        abort_if(!$alert, 404);

        DB::table('traffic_alerts')->where('id', $id)->increment('upvotes');

        return response()->json([
            'status' => 'success',
            'upvotes' => $alert->upvotes + 1,
        ]);
    }

    public function clear($id)
    {
        $updated = DB::table('traffic_alerts')->where('id', $id)->update([
            'status' => 'cleared',
            'updated_at' => Carbon::now(),
        ]);
        abort_if(!$updated && !DB::table('traffic_alerts')->where('id', $id)->exists(), 404);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Traffic alert marked as cleared.',
            ]);
        }

        return redirect()->back()->with('success', 'Traffic alert marked as cleared.');
    }
}

