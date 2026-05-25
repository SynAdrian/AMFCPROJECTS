@extends('format.layout')

@section('title', 'Post Details')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Post Preview</p>
            <h2>{{ $post->title }}</h2>
        </div>
    </header>

    <div class="entity-body">
        <div class="info-grid">
            <article class="info-card">
                <h4>Author</h4>
                <p>{{ $post->user?->username ?? 'Unknown author' }}</p>
                <p>User ID: {{ $post->user?->id ?? 'N/A' }}</p>
            </article>
            <article class="info-card">
                <h4>Timeline</h4>
                <p><strong>Created:</strong> {{ $post->created_at->format('Y-m-d H:i') }}</p>
                <p><strong>Updated:</strong> {{ $post->updated_at->format('Y-m-d H:i') }}</p>
            </article>
        </div>

        <h3 class="form-title">Content</h3>
        <div class="form-shell">
            <p style="line-height: 1.7; margin: 0; color: #32485e;">{{ $post->content }}</p>
        </div>

        <div class="form-actions">
            <a href="{{ route('posts.index') }}" class="button-secondary">Back to Posts</a>
            <span class="text-muted" style="margin-left:1rem;">Management disabled</span>
        </div>
    </div>
</section>
@endsection
