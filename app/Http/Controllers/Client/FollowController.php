<?php

namespace App\Http\Controllers\Client;

use App\Models\Like;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Follow;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function toggle($userId)
    {
        $followed = false;
        $me = Auth::user()->id;

        if ($me == $userId) {
            return redirect()->back()->with([
                'error' => trans('app.followErrorSelf'),
            ]);
        }

        $isFollow = Follow::where('following_id', $userId)
            ->where('follower_id', $me)
            ->first();

        if ($isFollow) {
            $isFollow->delete();
        } else {
            Follow::create([
                'following_id' => $userId,
                'follower_id' => $me,
            ]);
            NotificationHelper::send($userId, $me, 'follow');
            $followed = true;
        }

        if ($followed) {
            return redirect()->back()->with([
                'success' => trans('app.followed'),
            ]);
        }
        return redirect()->back()->with([
            'error' => trans('app.unfollowed'),
        ]);
    }
}