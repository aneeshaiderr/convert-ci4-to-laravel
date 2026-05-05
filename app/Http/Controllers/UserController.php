<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    public function dataTable(Request $request)
    {
        if (! $request->ajax()) {
            abort(404);
        }

        $query = User::select([
                'users.id',
                'users.username',
                'users.role',
                'user_infos.first_name',
                'user_infos.last_name',
                'user_infos.email',
            ])
            ->leftJoin('user_infos', 'users.id', '=', 'user_infos.user_id');

        if (! in_array(Auth::user()->role, ['super-admin', 'staff'])) {
            $query->where('users.id', Auth::id());
        }

        return DataTables::of($query)
            ->addColumn('action', function ($row) {
                return '<a href="' . route('users.edit', $row->id) . '" class="btn btn-primary btn-sm me-1">Edit</a>' .
                       '<button type="button" class="btn btn-danger btn-sm delete-user" data-id="' . $row->id . '">Delete</button>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:user_infos',
            'contact_no' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
            'role' => 'required|string|in:super-admin,staff,user',
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'name' => $request->first_name . ' ' . $request->last_name,
        ]);

        UserInfo::create([
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'contact_no' => $request->contact_no,
        ]);

        return response()->json(['status' => 'success', 'message' => 'User created successfully!']);
    }

    public function edit(User $user)
    {
        $user->load('userInfo');
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:user_infos,email,' . $user->userInfo->id,
            'contact_no' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
            'role' => 'required|string|in:super-admin,staff,user',
        ]);

        $user->update([
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,
            'name' => $request->first_name . ' ' . $request->last_name,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $user->userInfo->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'contact_no' => $request->contact_no,
        ]);

        return response()->json(['status' => 'success', 'message' => 'User updated successfully!']);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['status' => 'success', 'message' => 'User deleted successfully!']);
    }
}
