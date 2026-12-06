<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ServiceCategoryController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('service_categories')->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('icon_preview', function ($row) {
                    $color = $row->color ?? 'primary';
                    return '<span class="badge bg-'.$color.' bg-opacity-10 text-'.$color.' p-2 rounded-3 fs-6"><i class="'.$row->icon.'"></i></span>';
                })
                ->addColumn('status', function ($row) {
                    $checked = $row->is_active ? 'checked' : '';
                    return '<div class="form-check form-switch d-inline-block">
                        <input class="form-check-input" type="checkbox" role="switch" onchange="toggleStatus('.$row->id.')" '.$checked.'>
                    </div>';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<button onclick="editData('.$row->id.')" class="btn btn-sm btn-info me-1" title="Edit"><i class="fa-solid fa-pen"></i></button>';
                    $btn .= '<button onclick="deleteData('.$row->id.')" class="btn btn-sm btn-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['icon_preview', 'status', 'action'])
                ->make(true);
        }
        return view('backend.services.categories.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'slug' => 'required|string|max:50|unique:service_categories,slug',
            'name_bn' => 'required|string|max:100',
            'name_en' => 'required|string|max:100',
        ]);

        DB::table('service_categories')->insert([
            'slug' => strtolower(trim(str_replace(' ', '_', $request->slug))),
            'name_bn' => $request->name_bn,
            'name_en' => $request->name_en,
            'subtitle_bn' => $request->subtitle_bn,
            'subtitle_en' => $request->subtitle_en,
            'icon' => $request->icon ?? 'fa-solid fa-star',
            'color' => $request->color ?? 'primary',
            'bg_color' => $request->bg_color ?? 'bg-blue-soft',
            'link_url' => $request->link_url,
            'sort_order' => (int)$request->sort_order,
            'is_active' => $request->has('is_active') ? 1 : 0,
            'show_in_nearby' => $request->has('show_in_nearby') ? 1 : 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Service Category Added Successfully!']);
    }

    public function edit($id)
    {
        $data = DB::table('service_categories')->where('id', $id)->first();
        abort_if(!$data, 404);
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $category = DB::table('service_categories')->where('id', $id)->first();
        abort_if(!$category, 404);

        $request->validate([
            'slug' => 'required|string|max:50|unique:service_categories,slug,'.$id,
            'name_bn' => 'required|string|max:100',
            'name_en' => 'required|string|max:100',
        ]);

        DB::table('service_categories')->where('id', $id)->update([
            'slug' => strtolower(trim(str_replace(' ', '_', $request->slug))),
            'name_bn' => $request->name_bn,
            'name_en' => $request->name_en,
            'subtitle_bn' => $request->subtitle_bn,
            'subtitle_en' => $request->subtitle_en,
            'icon' => $request->icon ?? 'fa-solid fa-star',
            'color' => $request->color ?? 'primary',
            'bg_color' => $request->bg_color ?? 'bg-blue-soft',
            'link_url' => $request->link_url,
            'sort_order' => (int)$request->sort_order,
            'is_active' => $request->is_active ? 1 : 0,
            'show_in_nearby' => $request->show_in_nearby ? 1 : 0,
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Service Category Updated Successfully!']);
    }

    public function toggleStatus($id)
    {
        $category = DB::table('service_categories')->where('id', $id)->first();
        abort_if(!$category, 404);
        $newStatus = $category->is_active ? 0 : 1;
        DB::table('service_categories')->where('id', $id)->update([
            'is_active' => $newStatus,
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Status Updated Successfully!',
            'is_active' => (bool)$newStatus
        ]);
    }

    public function destroy($id)
    {
        $deleted = DB::table('service_categories')->where('id', $id)->delete();
        abort_if(!$deleted, 404);

        return response()->json(['message' => 'Service Category Deleted Successfully!']);
    }
}
