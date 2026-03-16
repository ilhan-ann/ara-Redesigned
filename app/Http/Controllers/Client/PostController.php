<?php

namespace App\Http\Controllers\Client;

use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use App\Models\Advertisement;
use App\Models\Group;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')
        ->whereNull('group_id')
            ->withCount('likes', 'comments')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $ads = Advertisement::where('is_active', true)->get();

        return view('client.posts.index')->with([
            'posts' => $posts,
            'ads'   => $ads,
        ]);
    }

    public function show($id)
    {
        $post = Post::where('id', $id)
            ->with('user')
            ->withCount('likes', 'comments')
            ->firstOrFail();

        $comments = Comment::where('post_id', $id)
            ->whereNull('parent_id')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('client.posts.show')->with([
            'post'     => $post,
            'comments' => $comments,
        ]);
    }

    public function create()
    {
        $groupId = request('group_id');
        $group   = null;

        if ($groupId) {
            $group = Group::findOrFail($groupId);
            if ($group->owner_id !== Auth::id()) {
                abort(403);
            }
        }

        return view('client.posts.create', compact('group'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'text'     => ['required', 'string'],
            'image'    => ['nullable', 'mimes:jpg,png,jpeg', 'max:2048'],
            'group_id' => ['nullable', 'exists:groups,id'],
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images/post-images', 'public');
        }

        Post::create([
            'user_id'    => Auth::id(),
            'content'    => $request->text,
            'image_path' => isset($imagePath) ? $imagePath : null,
            'view_count' => 0,
            'group_id'   => $request->group_id ?? null,
        ]);

        if ($request->group_id) {
            return redirect()->route('groups.show', $request->group_id)->with([
                'success' => trans('app.postCreated')
            ]);
        }

        return to_route('posts.index')->with([
            'success' => trans('app.postCreated')
        ]);
    }

    public function edit($id)
    {
        $post = Post::where('id', $id)->firstOrFail();

        return view('client.posts.edit')->with([
            'post' => $post
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'text' => ['required', 'string'],
        ]);

        $post = Post::where('id', $id)->firstOrFail();
        $post->content = $request->text;
        $post->save();

        return to_route('profile.show')->with([
            'success' => trans('app.postUpdated')
        ]);
    }

    public function destroy($id)
    {
        $post = Post::where('id', $id)->firstOrFail();

        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }

        $post->delete();

        return redirect()->back()->with([
            'success' => trans('app.postDeleted')
        ]);
    }
}