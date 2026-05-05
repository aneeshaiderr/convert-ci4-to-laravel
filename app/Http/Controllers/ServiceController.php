<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ServiceController extends Controller
{
    public function index()
    {
        return view('services.index');
    }

    public function dataTable(Request $request)
    {
        if (! $request->ajax()) {
            abort(404);
        }

        $data = Service::select('id', 'service_name', 'price', 'status')->get();

        return DataTables::of($data)
            ->addColumn('action', function ($row) {
                $btn = '<a href="' . route('services.edit', $row->id) . '" class="edit btn btn-primary btn-sm">Edit</a>';
                $btn .= ' <button type="button" class="delete btn btn-danger btn-sm" data-id="' . $row->id . '">Delete</button>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'status' => 'required|string',
        ]);

        Service::create($request->all());

        return response()->json(['status' => 'success', 'message' => 'Service created successfully!']);
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'status' => 'required|string',
        ]);

        $service = Service::findOrFail($id);
        $service->update($request->all());

        return response()->json(['status' => 'success', 'message' => 'Service updated successfully']);
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return response()->json(['status' => 'success', 'message' => 'Service deleted successfully']);
    }
}
