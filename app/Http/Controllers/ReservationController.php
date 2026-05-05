<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\UserInfo;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\Discount;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class ReservationController extends Controller
{
    public function index()
    {
        return view('reservations.index');
    }

    public function dataTable(Request $request)
    {
        if (! $request->ajax()) {
            abort(404);
        }

        $query = Reservation::select([
                'reservations.id',
                'reservations.hotel_code',
                'user_infos.email',
                'hotels.hotel_name',
                'reservations.room_id',
                'discounts.discount_name',
                'reservations.check_in',
                'reservations.check_out',
                'reservations.status',
            ])
            ->leftJoin('user_infos', 'reservations.user_info_id', '=', 'user_infos.id')
            ->leftJoin('hotels', 'reservations.hotel_id', '=', 'hotels.id')
            ->leftJoin('discounts', 'reservations.discount_id', '=', 'discounts.id');

        // Filter by current user's reservations if they are a regular user
        if (Auth::user()->role === 'user') {
            $userInfo = Auth::user()->userInfo;
            if ($userInfo) {
                $query->where('reservations.user_info_id', $userInfo->id);
            }
        }

        return DataTables::of($query)
            ->addColumn('action', function ($row) {
                return '<div class="d-flex gap-2 text-nowrap">' .
                       '<a href="' . route('reservations.edit', $row->id) . '" class="btn btn-primary btn-sm">Edit</a>' .
                       '<button type="button" class="btn btn-danger btn-sm delete-reservation" data-id="' . $row->id . '">Delete</button>' .
                       '</div>';
            })
            ->editColumn('status', function ($row) {
                $status = strtolower($row->status);
                if ($status === 'active') {
                    return '<span class="badge bg-success">Active</span>';
                }
                if ($status === 'completed') {
                    return '<span class="badge bg-info text-dark">Completed</span>';
                }
                return '<span class="badge bg-warning text-dark">' . ucfirst($status) . '</span>';
            })
            ->rawColumns(['action', 'status'])
            ->make(true);
    }

    public function create()
    {
        $emails = UserInfo::select('id', 'email')->orderBy('email')->get();
        $hotels = Hotel::all();
        $rooms = Room::all();
        $discounts = Discount::all();

        return view('reservations.create', compact('emails', 'hotels', 'rooms', 'discounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hotel_code' => 'required|string|max:255',
            'user_info_id' => 'required|exists:user_infos,id',
            'hotel_id' => 'required|exists:hotels,id',
            'room_id' => 'required|exists:rooms,id',
            'discount_id' => 'nullable|exists:discounts,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after_or_equal:check_in',
            'status' => 'required|in:active,completed,cancelled',
        ]);

        $data = $request->only([
            'hotel_code',
            'hotel_id',
            'room_id',
            'discount_id',
            'check_in',
            'check_out',
            'status',
        ]);

        if (Auth::user()->role === 'user') {
            $userInfo = Auth::user()->userInfo;
            if (!$userInfo) {
                return response()->json(['status' => 'error', 'message' => 'User info not found!'], 422);
            }
            $data['user_info_id'] = $userInfo->id;
        } else {
            $data['user_info_id'] = $request->user_info_id;
        }

        $data['discount_id'] = $data['discount_id'] ?: null;

        Reservation::create($data);

        return response()->json(['status' => 'success', 'message' => 'Reservation created successfully!']);
    }

    public function show(Reservation $reservation)
    {
        // Check if user is regular user and trying to access another user's reservation
        if (Auth::user()->role === 'user') {
            $userInfo = Auth::user()->userInfo;
            if (!$userInfo || $reservation->user_info_id !== $userInfo->id) {
                abort(403, 'Unauthorized to view this reservation');
            }
        }
        
        $reservation->load(['userInfo', 'hotel', 'room', 'discount']);
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        // Check if user is regular user and trying to access another user's reservation
        if (Auth::user()->role === 'user') {
            $userInfo = Auth::user()->userInfo;
            if (!$userInfo || $reservation->user_info_id !== $userInfo->id) {
                abort(403, 'Unauthorized to edit this reservation');
            }
        }
        
        $emails = UserInfo::select('id', 'email')->orderBy('email')->get();
        $hotels = Hotel::all();
        $rooms = Room::all();
        $discounts = Discount::all();

        return view('reservations.edit', compact('reservation', 'emails', 'hotels', 'rooms', 'discounts'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        // Check if user is regular user and trying to access another user's reservation
        if (Auth::user()->role === 'user') {
            $userInfo = Auth::user()->userInfo;
            if (!$userInfo || $reservation->user_info_id !== $userInfo->id) {
                abort(403, 'Unauthorized to update this reservation');
            }
        }
        
        $request->validate([
            'hotel_code' => 'required|string|max:255',
            'user_info_id' => 'required|exists:user_infos,id',
            'hotel_id' => 'required|exists:hotels,id',
            'room_id' => 'required|exists:rooms,id',
            'discount_id' => 'nullable|exists:discounts,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after_or_equal:check_in',
            'status' => 'required|in:active,completed,cancelled',
        ]);

        $data = $request->only([
            'hotel_code',
            'user_info_id',
            'hotel_id',
            'room_id',
            'discount_id',
            'check_in',
            'check_out',
            'status',
        ]);
        $data['discount_id'] = $data['discount_id'] ?: null;

        $reservation->update($data);

        return response()->json(['status' => 'success', 'message' => 'Reservation updated successfully!']);
    }

    public function destroy(Reservation $reservation)
    {
        // Check if user is regular user and trying to access another user's reservation
        if (Auth::user()->role === 'user') {
            $userInfo = Auth::user()->userInfo;
            if (!$userInfo || $reservation->user_info_id !== $userInfo->id) {
                abort(403, 'Unauthorized to delete this reservation');
            }
        }
        
        $reservation->delete();

        return response()->json(['status' => 'success', 'message' => 'Reservation deleted successfully!']);
    }
}
