<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::withCount('posts')
            ->when($request->search, fn($q) =>
                $q->where('username', 'like', "%{$request->search}%")
                  ->orWhere('name', 'like', "%{$request->search}%")
                  ->orWhere('surname', 'like', "%{$request->search}%")
            )
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function block($userId)
    {
        $user = User::where('id', $userId)->first();
        $user->is_blocked = $user->is_blocked ? 0 : 1;
        $user->save();

        return redirect()->back()->with([
            'success' => $user->is_blocked ? 'User blocked successfully' : 'User unblocked successfully',
        ]);
    }
}