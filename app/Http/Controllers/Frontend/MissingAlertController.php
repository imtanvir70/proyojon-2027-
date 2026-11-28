<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MissingAlert;
use App\Models\MissingAlertSighting;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class MissingAlertController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('bn');
        $category = $request->query('category');
        $search = $request->query('search');

        $query = MissingAlert::active()->with(['user', 'sightings']);

        if ($category && in_array($category, ['vehicle', 'person', 'pet', 'valuable'])) {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('identifier', 'like', "%{$search}%")
                  ->orWhere('last_seen_location', 'like', "%{$search}%")
                  ->orWhere('contact_phone', 'like', "%{$search}%");
            });
        }

        $alerts = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        $categoryCounts = [
            'all' => MissingAlert::active()->count(),
            'person' => MissingAlert::active()->where('category', 'person')->count(),
            'vehicle' => MissingAlert::active()->where('category', 'vehicle')->count(),
            'pet' => MissingAlert::active()->where('category', 'pet')->count(),
            'valuable' => MissingAlert::active()->where('category', 'valuable')->count(),
        ];

        return view('frontend.missing.index', compact('alerts', 'categoryCounts', 'category', 'search'));
    }

    public function show($id)
    {
        Carbon::setLocale('bn');
        $alert = MissingAlert::with(['user', 'sightings' => function($q) {
            $q->orderBy('created_at', 'desc');
        }])->findOrFail($id);

        $recentSightings = $alert->sightings;
        $relatedAlerts = MissingAlert::active()->where('id', '!=', $id)->where('category', $alert->category)->take(4)->get();

        return view('frontend.missing.show', compact('alert', 'recentSightings', 'relatedAlerts'));
    }

    public function create()
    {
        if (!session()->has('user_id')) {
            session(['url.intended' => route('missing.create')]);
            return redirect()->route('login')->with('info', 'অনুগ্রহ করে জরুরি সন্ধান পোস্ট করার আগে লগইন করুন।');
        }

        return view('frontend.missing.create');
    }

    public function store(Request $request)
    {
        $userId = auth()->id() ?? session('user_id');
        if (!$userId) {
            $firstUser = User::first();
            $userId = $firstUser ? $firstUser->id : 1;
        }

        $validator = Validator::make($request->all(), [
            'category' => 'required|in:vehicle,person,pet,valuable',
            'title' => 'required|string|max:255',
            'identifier' => 'nullable|string|max:500',
            'last_seen_location' => 'required|string|max:255',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'contact_phone' => 'required|string|max:30',
            'reward' => 'nullable|string|max:100',
            'photo' => 'nullable|image|max:4096',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $uploadDir = public_path('uploads/missing');
            File::ensureDirectoryExists($uploadDir);
            $filename = 'missing_' . time() . '_' . Str::random(8) . '.webp';

            $manager = new ImageManager(new Driver());
            $image = $manager->read($file->getRealPath());
            $image->scaleDown(width: 800);
            $image->toWebp(80)->save($uploadDir . DIRECTORY_SEPARATOR . $filename);

            $photoPath = 'uploads/missing/' . $filename;
        }

        $alert = MissingAlert::create([
            'user_id' => $userId,
            'category' => $request->category,
            'title' => $request->title,
            'identifier' => $request->identifier,
            'photo_path' => $photoPath,
            'last_seen_location' => $request->last_seen_location,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'contact_phone' => $request->contact_phone,
            'reward' => $request->reward,
            'status' => 'active',
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Missing alert registered successfully!',
                'redirect' => route('missing.show', $alert->id),
            ]);
        }

        return redirect()->route('missing.show', $alert->id)->with('success', 'জরুরি সন্ধান অ্যালার্ট সফলভাবে প্রকাশিত হয়েছে!');
    }

    public function storeSighting(Request $request, $id)
    {
        $alert = MissingAlert::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'location_name' => 'required|string|max:255',
            'note' => 'required|string|max:1000',
            'reporter_phone' => 'nullable|string|max:30',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $sighting = MissingAlertSighting::create([
            'missing_alert_id' => $alert->id,
            'reporter_phone' => $request->reporter_phone,
            'location_name' => $request->location_name,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'note' => $request->note,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Sighting report recorded! Thank you for helping.',
                'sighting' => $sighting,
            ]);
        }

        return redirect()->back()->with('success', 'আপনার দেখা তথ্যের রিপোর্ট সফলভাবে গৃহীত হয়েছে। ধন্যবাদ!');
    }

    public function resolve($id)
    {
        $alert = MissingAlert::findOrFail($id);
        $alert->update(['status' => 'resolved']);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Missing alert marked as resolved.',
            ]);
        }

        return redirect()->back()->with('success', 'জরুরি সন্ধান অ্যালার্ট সফলভাবে সমাধান করা হয়েছে।');
    }
}

