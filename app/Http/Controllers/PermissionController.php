<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::with('user.userInfo')->get();
        return view('permissions.index', compact('permissions'));
    }

    public function create()
    {
        $users = User::with('userInfo')->get();
        return view('permissions.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'permission' => 'required|string|max:255',
        ]);

        $existing = Permission::where('user_id', $request->user_id)
                             ->where('permission', $request->permission)
                             ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Permission already assigned to this user');
        }

        Permission::create($request->only(['user_id', 'permission']));

        return redirect()->route('permissions.index')->with('success', 'Permission assigned successfully');
    }

    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();

        return redirect()->route('permissions.index')->with('success', 'Permission removed successfully');
    }
}
