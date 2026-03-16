<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $posts_count = [];
        $dates = [];

        for ($i = 9; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $posts_count[] = Post::whereDate('created_at', $date)->count();
            $dates[] = $date;
        }

        return view('admin.dashboard.index')->with([
            'posts_count'   => $posts_count,
            'dates'         => $dates,
            'total_posts'   => Post::count(),
            'total_users'   => User::count(),
            'total_comments'=> Comment::count(),
            'total_views'   => Post::sum('view_count'),
        ]);
    }
}