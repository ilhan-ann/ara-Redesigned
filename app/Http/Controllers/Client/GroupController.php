<?php

namespace App\Http\Controllers\Client;

use App\Models\Group;
use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{
    public function index()
    {
        $myGroups = Group::where('owner_id', Auth::id())
            ->withCount('members')
            ->get();

        $joinedGroups = Group::whereHas('members', fn($q) => $q->where('user_id', Auth::id()))
            ->withCount('members')
            ->get();

        return view('client.groups.index', compact('myGroups', 'joinedGroups'));
    }

    public function create()
    {
        return view('client.groups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'string', 'min:3', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'avatar'      => ['nullable', 'mimes:jpg,png,jpeg', 'max:2048'],
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('groups', 'public');
        }

        $group = Group::create([
            'name'        => $request->name,
            'description' => $request->description,
            'avatar'      => $avatarPath,
            'owner_id'    => Auth::id(),
        ]);

        return redirect()->route('groups.show', $group->id)
            ->with('success', 'Группа создана');
    }

    public function show($id)
    {
        $group = Group::with('owner')->withCount('members')->findOrFail($id);

        if (!$group->isMember(Auth::user())) {
            abort(403, 'Доступ запрещён');
        }

        $posts = Post::where('group_id', $group->id)
            ->with('user')
            ->withCount('likes', 'comments')
            ->orderBy('created_at', 'desc')
            ->get();

        $members = $group->members()->get();

        return view('client.groups.show', compact('group', 'posts', 'members'));
    }

    public function invite(Request $request, $id)
    {
        $group = Group::findOrFail($id);

        if ($group->owner_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'username' => ['required', 'string'],
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Пользователь не найден');
        }

        if ($group->isMember($user)) {
            return redirect()->back()->with('error', 'Пользователь уже в группе');
        }

        $group->members()->attach($user->id);

        return redirect()->back()->with('success', 'Пользователь добавлен');
    }

    public function kick($groupId, $userId)
    {
        $group = Group::findOrFail($groupId);

        if ($group->owner_id !== Auth::id()) {
            abort(403);
        }

        $group->members()->detach($userId);

        return redirect()->back()->with('success', 'Пользователь удалён');
    }

    public function destroy($id)
    {
        $group = Group::findOrFail($id);

        if ($group->owner_id !== Auth::id()) {
            abort(403);
        }

        $group->delete();

        return redirect()->route('groups.index')->with('success', 'Группа удалена');
    }
}