<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    // public function index()
    // {
    //     $users = User::all();
    //     return view('admin.users.index', compact('users'));
    // }
    public function index(Request $request)
    {
        $users = User::when($request->search, function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%');
        })->get();

        return view('admin.users.index', compact('users'));
    }
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted!');
    }
    public function toggleAdmin($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_admin' => !$user->is_admin]);
        return redirect()->back()->with('success', 'User role updated!');
    }
}
