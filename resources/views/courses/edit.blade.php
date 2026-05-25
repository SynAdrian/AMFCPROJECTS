@extends('format.layout')

@section('title', 'Edit Course')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Course Setup</p>
            <h2>Edit Course</h2>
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

        <form action="{{ route('courses.update', $course->id) }}" method="POST" class="form-shell">
            @csrf
            @method('PUT')

            <h3 class="form-title">Update Course Information</h3>
            <div class="form-grid">
                <div class="form-field">
                    <label for="code">Course Code</label>
                    <input type="text" id="code" name="code" value="{{ old('code', $course->code) }}" required>
                </div>

                <div class="form-field">
                    <label for="name">Course Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}" required>
                </div>

                <div class="form-field form-field-full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5">{{ old('description', $course->description) }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('courses.show', $course->id) }}" class="button-secondary">Cancel</a>
                <button type="submit" class="button-primary">Update Course</button>
            </div>
        </form>
    </div>
</section>
@endsection
