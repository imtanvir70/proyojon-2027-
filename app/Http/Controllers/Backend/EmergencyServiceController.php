<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class EmergencyServiceController extends Controller
{
    public function index(Request $request, $type)
    {
        if ($request->ajax()) {
            $data = DB::table('emergency_services')->where('type', $type)->orderBy('id', 'desc');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('status', function ($row) {
                    return $row->is_active 
                        ? '<span class="badge bg-success">Active</span>' 
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<button onclick="editData('.$row->id.')" class="btn btn-sm btn-info me-1"><i class="fa-solid fa-pen"></i></button>';
                    $btn .= '<button onclick="deleteData('.$row->id.')" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('backend.emergency.index', compact('type'));
    }

    public function store(Request $request, $type)
    {
        DB::table('emergency_services')->insert([
            'type' => $type,
            'name_bn' => $request->name_bn,
            'name_en' => $request->name_en,
            'blood_group' => $request->blood_group,
            'phone' => $request->phone,
            'address' => $request->address,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'is_active' => $request->is_active,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return response()->json(['message' => 'Record Added Successfully!']);
    }

    public function edit($id)
    {
        $data = DB::table('emergency_services')->where('id', $id)->first();
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        DB::table('emergency_services')->where('id', $id)->update([
            'name_bn' => $request->name_bn,
            'name_en' => $request->name_en,
            'blood_group' => $request->blood_group,
            'phone' => $request->phone,
            'address' => $request->address,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'is_active' => $request->is_active,
            'updated_at' => now(),
        ]);
        return response()->json(['message' => 'Record Updated Successfully!']);
    }

    public function destroy($id)
    {
        DB::table('emergency_services')->where('id', $id)->delete();
        return response()->json(['message' => 'Record Deleted Successfully!']);
    }
}