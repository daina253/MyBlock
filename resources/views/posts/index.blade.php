@extends('layout')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1>Posts</h1>
            @auth
                <a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">Create New Post</a>
            @endauth

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($posts->isEmpty())
                <p>No posts yet. Be the first to create one!</p>
            @else
                @foreach($posts as $post)
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('posts.show', $post->id) }}">{{ $post->tittle }}</a>
                            </h5>
                            <p class="card-text text-muted">
                                By <strong>{{ $post->user->name }}</strong> on {{ $post->created_at->format('M d, Y') }}
                            </p>
                            <p class="card-text">{{ Str::limit($post->content, 150) }}</p>
                            
                            <div class="d-flex gap-2">
                                <span class="badge bg-info">
                                    <i class="fas fa-heart"></i> {{ $post->likes->count() }} Likes
                                </span>
                                <span class="badge bg-secondary">
                                    <i class="fas fa-comment"></i> {{ $post->comments->count() }} Comments
                                </span>
                            </div>

                            <div class="mt-3">
                                <a href="{{ route('posts.show', $post->id) }}" class="btn btn-sm btn-info">View</a>
                                @auth
                                    @if(auth()->id() === $post->user_id)
                                        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection
