@extends('layout')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card mb-4">
                <div class="card-body">
                    <h1 class="card-title">{{ $post->tittle }}</h1>
                    <p class="text-muted">
                        By <strong>{{ $post->user->name }}</strong> on {{ $post->created_at->format('M d, Y H:i') }}
                    </p>
                    <hr>
                    <p class="card-text">{{ $post->content }}</p>

                    <div class="d-flex gap-2 mb-3">
                        <span class="badge bg-info">
                            <i class="fas fa-heart"></i> {{ $post->likes->count() }} Likes
                        </span>
                        <span class="badge bg-secondary">
                            <i class="fas fa-comment"></i> {{ $post->comments->count() }} Comments
                        </span>
                    </div>

                    <div class="mb-3">
                        @auth
                            @if($post->likedBy(auth()->user()))
                                <form action="{{ route('posts.unlike', $post->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-heart"></i> Unlike
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('posts.like', $post->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="far fa-heart"></i> Like
                                    </button>
                                </form>
                            @endif

                            @if(auth()->id() === $post->user_id)
                                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('register') }}" class="btn btn-outline-danger btn-sm">Like (Login required)</a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Comments Section -->
            <div class="card">
                <div class="card-header">
                    <h5>Comments ({{ $post->comments->count() }})</h5>
                </div>
                <div class="card-body">
                    @auth
                        <form action="{{ route('comments.store', $post->id) }}" method="POST" class="mb-3">
                            @csrf
                            <div class="mb-2">
                                <textarea class="form-control @error('comment') is-invalid @enderror" name="comment" rows="3" placeholder="Write a comment..." required></textarea>
                                @error('comment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">Post Comment</button>
                        </form>
                    @else
                        <p class="text-muted mb-3"><a href="{{ route('register') }}">Login</a> to comment</p>
                    @endauth

                    @if($post->comments->isEmpty())
                        <p class="text-muted">No comments yet. Be the first to comment!</p>
                    @else
                        @foreach($post->comments as $comment)
                            <div class="border-bottom pb-3 mb-3">
                                <p class="mb-1">
                                    <strong>{{ $comment->user->name }}</strong>
                                    <span class="text-muted small">{{ $comment->created_at->format('M d, Y H:i') }}</span>
                                </p>
                                <p class="mb-2">{{ $comment->comment }}</p>
                                @auth
                                    @if(auth()->id() === $comment->user_id)
                                        <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm btn-sm" onclick="return confirm('Delete this comment?')">Delete</button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back to Posts</a>
            </div>
        </div>
    </div>
</div>
@endsection
