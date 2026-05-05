<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class DiscountController extends Controller
{
    public function index()
    {
        return view('discounts.index');
    }

    public function dataTable(Request $request)
    {
        if (! $request->ajax()) {
            abort(404);
        }

        $query = Discount::select('id', 'discount_type', 'discount_name', 'value', 'start_date', 'end_date', 'status');

        return DataTables::of($query)
            ->addColumn('action', function ($row) {
                return '<div class="d-flex gap-2 text-nowrap">' .
                       '<a href="' . route('discounts.edit', $row->id) . '" class="btn btn-primary btn-sm">Edit</a>' .
                       '<button type="button" class="btn btn-danger btn-sm delete-discount" data-id="' . $row->id . '">Delete</button>' .
                       '</div>';
            })
            ->editColumn('status', function ($row) {
                return '<span class="badge bg-' . ($row->status === 'active' ? 'success' : 'danger') . '">' . ucfirst($row->status) . '</span>';
            })
            ->rawColumns(['action', 'status'])
            ->make(true);
    }

    public function create()
    {
        return view('discounts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'discount_type' => 'required|string|max:50',
            'discount_name' => 'required|string|max:255',
            'value' => 'required|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,inactive',
        ]);

        Discount::create($request->all());

        return response()->json(['status' => 'success', 'message' => 'Discount created successfully!']);
    }

    public function edit(Discount $discount)
    {
        return view('discounts.edit', compact('discount'));
    }

    public function update(Request $request, Discount $discount)
    {
        $request->validate([
            'discount_type' => 'required|string|max:50',
            'discount_name' => 'required|string|max:255',
            'value' => 'required|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,inactive',
        ]);

        $discount->update($request->all());

        return response()->json(['status' => 'success', 'message' => 'Discount updated successfully!']);
    }

    public function destroy(Discount $discount)
    {
        $discount->delete();

        return response()->json(['status' => 'success', 'message' => 'Discount deleted successfully!']);
    }
}
