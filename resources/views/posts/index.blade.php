@extends('format.layout')

@section('title', 'Posts')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Content</p>
            <h2>Posts</h2>
        </div>
        <div class="entity-actions">
            <span class="badge-soft">Posts management disabled</span>
        </div>
    </header>

    <div class="entity-body">
        @if ($message = Session::get('success'))
            <div class="flash-success">{{ $message }}</div>
        @endif

        <div class="content-table-wrap">
            <table class="content-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                        <tr>
                            <td>{{ $post->id }}</td>
                            <td>{{ Str::limit($post->title, 55) }}</td>
                            <td>{{ $post->user?->username ?? 'Unknown author' }}</td>
                            <td>{{ $post->created_at->format('Y-m-d') }}</td>
                            <td>
                                <div class="table-actions">
                                    <span class="text-muted">Management removed</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center empty-row">No posts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-center">
            {{ $posts->links() }}
        </div>
    </div>
</section>
@endsection
