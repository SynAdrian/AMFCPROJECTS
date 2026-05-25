@extends('format.layout')

@section('title', 'Create New Course')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Course Setup</p>
            <h2>Create New Course</h2>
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

        <form action="{{ route('courses.store') }}" method="POST" class="form-shell">
            @csrf

            <h3 class="form-title">Course Information</h3>
            <div class="form-grid">
                <div class="form-field">
                    <label for="code">Course Code</label>
                    <input type="text" id="code" name="code" value="{{ old('code') }}" placeholder="e.g. CS101" required>
                </div>

                <div class="form-field">
                    <label for="name">Course Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Introduction to Computer Science" required>
                </div>

                <div class="form-field form-field-full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="6" placeholder="Describe the course objectives and coverage">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('courses.index') }}" class="button-secondary">Cancel</a>
                <button type="submit" class="button-primary">Create Course</button>
            </div>
        </form>
    </div>
</section>
@endsection
