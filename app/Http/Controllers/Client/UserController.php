<?php

namespace App\Http\Controllers\Client;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;

class UserController extends Controller
{
     public function index(Request $request)
{
    $users = User::whereNot('id', Auth::id())
        ->when($request->search, fn($q) =>
            $q->where('username', 'like', "%{$request->search}%")
              ->orWhere('name', 'like', "%{$request->search}%")
        )
        ->when(!$request->search, fn($q) => $q->whereRaw('1=0'))
        ->get();

    return view('client.users.index')->with([
        'users' => $users
    ]);
}

    public function show($id)
{
    $user = User::withCount('posts', 'followers', 'following')
        ->findOrFail($id);

    $posts = Post::where('user_id', $id)
        ->withCount('likes', 'comments')
        ->latest()
        ->get();

    return view('client.users.show')->with([
        'user'  => $user,
        'posts' => $posts,
    ]);
}
}
