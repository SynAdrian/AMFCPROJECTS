@extends('format.layout')

@section('title', 'Create New Post')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Publishing</p>
            <h2>Create New Post</h2>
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

        <form action="{{ route('posts.store') }}" method="POST" class="form-shell">
            @csrf

            <h3 class="form-title">Post Details</h3>
            <div class="form-grid">
                <div class="form-field form-field-full">
                    <label for="title">Post Title</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Enter post title" required>
                </div>

                <div class="form-field form-field-full">
                    <label for="content">Content</label>
                    <textarea id="content" name="content" rows="8" placeholder="Write your post content here" required>{{ old('content') }}</textarea>
                </div>

                <div class="form-field form-field-full">
                    <label for="user_id">Author</label>
                    <select id="user_id" name="user_id" required>
                        <option value="">Select an author</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->username }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('posts.index') }}" class="button-secondary">Cancel</a>
                <button type="submit" class="button-primary">Create Post</button>
            </div>
        </form>
    </div>
</section>
@endsection
