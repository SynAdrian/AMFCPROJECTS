@extends('format.layout')

@section('title', 'Edit Enrollment')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Enrollment</p>
            <h2>Edit Enrollment</h2>
        </div>
    </header>

    <div class="entity-body">
        @if (session('error'))
            <div class="flash-error">{{ session('error') }}</div>
        @endif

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

        <div class="form-shell">
            <p class="text-muted">Enrollments management has been disabled.</p>
            <div class="form-actions">
                <a href="{{ route('course-students.show', $enrollment->id) }}" class="button-secondary">Back</a>
            </div>
        </div>
    </div>
</section>
@endsection
