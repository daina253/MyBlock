<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostModel;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = PostModel::where('is_published', true)
            ->with('user', 'likes', 'comments')
            ->latest()
            ->get();
        
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tittle' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        PostModel::create([
            'user_id' => Auth::id(),
            'tittle' => $request->tittle,
            'content' => $request->content,
            'is_published' => true,
        ]);

        return redirect('/posts')->with('success', 'Post created successfully!');
    }

    public function show($id)
    {
        $post = PostModel::with('user', 'likes', 'comments.user')->findOrFail($id);
        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = PostModel::findOrFail($id);
        
        if ($post->user_id !== Auth::id()) {
            return redirect('/posts')->with('error', 'Unauthorized');
        }

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = PostModel::findOrFail($id);
        
        if ($post->user_id !== Auth::id()) {
            return redirect('/posts')->with('error', 'Unauthorized');
        }

        $request->validate([
            'tittle' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $post->update([
            'tittle' => $request->tittle,
            'content' => $request->content,
        ]);

        return redirect('/posts/' . $post->id)->with('success', 'Post updated successfully!');
    }

    public function destroy($id)
    {
        $post = PostModel::findOrFail($id);
        
        if ($post->user_id !== Auth::id()) {
            return redirect('/posts')->with('error', 'Unauthorized');
        }

        $post->delete();

        return redirect('/posts')->with('success', 'Post deleted successfully!');
    }
}
