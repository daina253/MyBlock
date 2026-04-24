<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LikeModel;
use App\Models\PostModel;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function store(Request $request, $postId)
    {
        $post = PostModel::findOrFail($postId);
        
        $like = LikeModel::where('post_id', $postId)
            ->where('user_id', Auth::id())
            ->first();

        if ($like) {
            $like->delete();
            return back()->with('success', 'Like removed!');
        }

        LikeModel::create([
            'post_id' => $postId,
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Post liked!');
    }

    public function destroy($postId)
    {
        LikeModel::where('post_id', $postId)
            ->where('user_id', Auth::id())
            ->delete();

        return back()->with('success', 'Like removed!');
    }
}
