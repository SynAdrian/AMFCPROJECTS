@extends('format.layout')


@section('title', 'Student List')

@section('content')
    <section
        class="entity-shell js-student-crud-root"
        data-students-index-url="{{ route('students.index') }}"
        data-auto-reload-ms="30000"
    >
        <header class="entity-header">
            <div>
                <p>Logged in as: {{ session('Logged_username') }}</p>
                <p class="entity-kicker">Student Management</p>
                <h2>Student Directory</h2>
                <p class="entity-subtitle">Browse student records, review contact details, and manage updates.</p>
            </div>
            <div class="entity-actions">
                <a href="{{ route('students.create') }}" class="button-primary js-student-create">Add Student</a>
            </div>
        </header>

        @include('students.partials._list', ['students' => $students])
    </section>

    <div class="ajax-modal" id="studentAjaxModal" aria-hidden="true">
        <div class="ajax-modal-backdrop ajax-modal-close"></div>
        <div class="ajax-modal-dialog" role="dialog" aria-modal="true" aria-label="Student management popup">
            <button type="button" class="ajax-modal-x ajax-modal-close" aria-label="Close popup">&times;</button>
            <div class="ajax-modal-content" id="studentAjaxModalContent"></div>
        </div>
    </div>
@endsection
@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection
