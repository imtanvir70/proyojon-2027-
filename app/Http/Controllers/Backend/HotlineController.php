<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hotline;
use Yajra\DataTables\Facades\DataTables;

class HotlineController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Hotline::orderBy('sort_order', 'asc')->orderBy('id', 'asc');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('number_badge', function ($row) {
                    $color = $row->color_class ?? 'primary';
                    return '<span class="badge bg-'.$color.' px-2.5 py-1.5 fs-6"><i class="'.$row->icon.' me-1"></i>'.$row->number.' ('.$row->number_bn.')</span>';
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
                ->rawColumns(['number_badge', 'status', 'action'])
                ->make(true);
        }
        return view('backend.services.hotlines.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'number' => 'required|string|max:30',
            'name_bn' => 'required|string|max:100',
            'name_en' => 'required|string|max:100',
        ]);

        Hotline::create([
            'number' => trim($request->number),
            'number_bn' => $request->number_bn ?: $request->number,
            'name_bn' => $request->name_bn,
            'name_en' => $request->name_en,
            'desc_bn' => $request->desc_bn,
            'desc_en' => $request->desc_en,
            'icon' => $request->icon ?? 'fa-solid fa-phone',
            'color_class' => $request->color_class ?? 'primary',
            'tint_class' => $request->tint_class ?? 'tint-blue',
            'sort_order' => (int)$request->sort_order,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return response()->json(['message' => 'Hotline Added Successfully!']);
    }

    public function edit($id)
    {
        $data = Hotline::findOrFail($id);
        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        $hotline = Hotline::findOrFail($id);

        $request->validate([
            'number' => 'required|string|max:30',
            'name_bn' => 'required|string|max:100',
            'name_en' => 'required|string|max:100',
        ]);

        $hotline->update([
            'number' => trim($request->number),
            'number_bn' => $request->number_bn ?: $request->number,
            'name_bn' => $request->name_bn,
            'name_en' => $request->name_en,
            'desc_bn' => $request->desc_bn,
            'desc_en' => $request->desc_en,
            'icon' => $request->icon ?? 'fa-solid fa-phone',
            'color_class' => $request->color_class ?? 'primary',
            'tint_class' => $request->tint_class ?? 'tint-blue',
            'sort_order' => (int)$request->sort_order,
            'is_active' => $request->is_active ? 1 : 0,
        ]);

        return response()->json(['message' => 'Hotline Updated Successfully!']);
    }

    public function toggleStatus($id)
    {
        $hotline = Hotline::findOrFail($id);
        $hotline->is_active = !$hotline->is_active;
        $hotline->save();

        return response()->json([
            'message' => 'Hotline Status Updated Successfully!',
            'is_active' => $hotline->is_active
        ]);
    }

    public function destroy($id)
    {
        $hotline = Hotline::findOrFail($id);
        $hotline->delete();

        return response()->json(['message' => 'Hotline Deleted Successfully!']);
    }
}
