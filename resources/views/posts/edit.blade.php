@extends('format.layout')

@section('title', 'Edit Post')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Publishing</p>
            <h2>Edit Post</h2>
        </div>
    </header>

    <div class="entity-body">
        @if ($errors->any())
            <div class="flash-error">
                Please fix the following errors:
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('posts.update', $post->id) }}" method="POST" class="form-shell">
            @csrf
            @method('PUT')

            <h3 class="form-title">Update Post Content</h3>
            <div class="form-grid">
                <div class="form-field form-field-full">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required>
                </div>

                <div class="form-field form-field-full">
                    <label for="content">Content</label>
                    <textarea id="content" name="content" rows="7" required>{{ old('content', $post->content) }}</textarea>
                </div>

                <div class="form-field form-field-full">
                    <label for="user_id">Author</label>
                    <select id="user_id" name="user_id" required>
                        <option value="">Select Author</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id', $post->user_id) == $user->id ? 'selected' : '' }}>{{ $user->username }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('posts.show', $post->id) }}" class="button-secondary">Cancel</a>
                <button type="submit" class="button-primary">Update Post</button>
            </div>
        </form>
    </div>
</section>
@endsection
