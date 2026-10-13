<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class BloodDonorController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('blood_donors')->orderBy('id', 'desc');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('blood_group', function ($row) {
                    return '<span class="badge bg-danger px-3 py-2 fw-bold">' . $row->blood_group . '</span>';
                })
                ->addColumn('status', function ($row) {
                    return $row->is_active 
                        ? '<span class="badge bg-success px-3 py-2">Active</span>' 
                        : '<span class="badge bg-secondary px-3 py-2">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<button onclick="editData('.$row->id.')" class="btn btn-sm btn-info me-1" title="Edit"><i class="fa-solid fa-pen"></i></button>';
                    $btn .= '<button onclick="deleteData('.$row->id.')" class="btn btn-sm btn-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['blood_group', 'status', 'action'])
                ->make(true);
        }
        return view('backend.blood.index');
    }

    public function store(Request $request)
    {
        DB::table('blood_donors')->insert([
            'name' => $request->name,
            'blood_group' => $request->blood_group,
            'phone' => $request->phone,
            'address' => $request->address,
            'last_donation_date' => $request->last_donation_date,
            'is_active' => $request->is_active,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return response()->json(['message' => 'Blood Donor Added Successfully!']);
    }

    public function edit($id)
    {
        $data = DB::table('blood_donors')->where('id', $id)->first();
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        DB::table('blood_donors')->where('id', $id)->update([
            'name' => $request->name,
            'blood_group' => $request->blood_group,
            'phone' => $request->phone,
            'address' => $request->address,
            'last_donation_date' => $request->last_donation_date,
            'is_active' => $request->is_active,
            'updated_at' => now(),
        ]);
        return response()->json(['message' => 'Blood Donor Updated Successfully!']);
    }

    public function destroy($id)
    {
        DB::table('blood_donors')->where('id', $id)->delete();
        return response()->json(['message' => 'Donor Deleted Successfully!']);
    }
}