<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class HotelController extends Controller
{
    public function index()
    {
        return view('hotels.index');
    }

    public function dataTable(Request $request)
    {
        if (! $request->ajax()) {
            abort(404);
        }

        $query = Hotel::select('id', 'hotel_name', 'address', 'contact_no');

        return DataTables::of($query)
            ->addColumn('action', function ($row) {
                return '<a href="' . route('hotels.edit', $row->id) . '" class="btn btn-primary btn-sm me-1">Edit</a>' .
                       '<button type="button" class="btn btn-danger btn-sm delete-hotel" data-id="' . $row->id . '">Delete</button>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('hotels.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'hotel_name' => 'required|string|max:255',
            'address' => 'required|string',
            'contact_no' => 'required|string|max:20',
        ]);

        Hotel::create($request->all());

        return response()->json(['status' => 'success', 'message' => 'Hotel created successfully!']);
    }

    public function edit(Hotel $hotel)
    {
        return view('hotels.edit', compact('hotel'));
    }

    public function update(Request $request, Hotel $hotel)
    {
        $request->validate([
            'hotel_name' => 'required|string|max:255',
            'address' => 'required|string',
            'contact_no' => 'required|string|max:20',
        ]);

        $hotel->update($request->all());

        return response()->json(['status' => 'success', 'message' => 'Hotel updated successfully!']);
    }

    public function destroy(Hotel $hotel)
    {
        $hotel->delete();

        return response()->json(['status' => 'success', 'message' => 'Hotel deleted successfully!']);
    }
}
