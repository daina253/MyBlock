<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CommentsModel;
use App\Models\PostModel;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, $postId)
    {
        $post = PostModel::findOrFail($postId);

        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        CommentsModel::create([
            'post_id' => $postId,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Comment added!');
    }

    public function destroy($commentId)
    {
        $comment = CommentsModel::findOrFail($commentId);

        if ($comment->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized');
        }

        $comment->delete();

        return back()->with('success', 'Comment deleted!');
    }
}
