<?php

namespace App\Http\Controllers\Admin;

use App\Models\Comment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CommentController extends Controller
{
    public function index(Request $request)
    {
        $comments = Comment::with(['user', 'post'])
            ->when($request->search, fn($q) =>
                $q->where('comment', 'like', "%{$request->search}%")
                  ->orWhereHas('user', fn($u) =>
                      $u->where('username', 'like', "%{$request->search}%")
                  )
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.comments.index', compact('comments'));
    }

    public function destroy($commentId)
    {
        Comment::findOrFail($commentId)->delete();
        return back()->with('success', 'Comment deleted.');
    }
}