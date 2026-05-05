<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class RoomController extends Controller
{
    public function index()
    {
        return view('rooms.index');
    }

    public function dataTable(Request $request)
    {
        if (! $request->ajax()) {
            abort(404);
        }

        $query = Room::select('id', 'room_number', 'floor', 'beds', 'max_guests', 'status');

        return DataTables::of($query)
            ->addColumn('action', function ($row) {
                return '<a href="' . route('rooms.edit', $row->id) . '" class="btn btn-primary btn-sm me-1">Edit</a>' .
                       '<button type="button" class="btn btn-danger btn-sm delete-room" data-id="' . $row->id . '">Delete</button>';
            })
            ->editColumn('status', function ($row) {
                return '<span class="badge bg-' . ($row->status === 'available' ? 'success' : 'warning') . '">' . ucfirst($row->status) . '</span>';
            })
            ->rawColumns(['action', 'status'])
            ->make(true);
    }

    public function create()
    {
        $hotels = Hotel::all();
        return view('rooms.create', compact('hotels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_number' => 'required|string|max:50',
            'floor' => 'required|string|max:50',
            'beds' => 'required|integer|min:1',
            'max_guests' => 'required|integer|min:1',
            'hotel_id' => 'required|exists:hotels,id',
            'status' => 'required|in:available,unavailable',
        ]);

        Room::create($request->all());

        return response()->json(['status' => 'success', 'message' => 'Room created successfully!']);
    }

    public function edit(Room $room)
    {
        $hotels = Hotel::all();
        return view('rooms.edit', compact('room', 'hotels'));
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'room_number' => 'required|string|max:50',
            'floor' => 'required|string|max:50',
            'beds' => 'required|integer|min:1',
            'max_guests' => 'required|integer|min:1',
            'hotel_id' => 'required|exists:hotels,id',
            'status' => 'required|in:available,unavailable',
        ]);

        $room->update($request->all());

        return response()->json(['status' => 'success', 'message' => 'Room updated successfully!']);
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return response()->json(['status' => 'success', 'message' => 'Room deleted successfully!']);
    }
}
