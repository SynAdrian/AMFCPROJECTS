@extends('format.layout')

@section('title', 'Course Enrollments')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Enrollment</p>
            <h2>Student Course Enrollments</h2>
        </div>
        <div class="entity-actions">
            <span class="badge-soft">Enrollments management disabled</span>
        </div>
    </header>

    <div class="entity-body">
        @if ($message = Session::get('success'))
            <div class="flash-success">{{ $message }}</div>
        @endif

        @if ($message = Session::get('error'))
            <div class="flash-error">{{ $message }}</div>
        @endif

        <div class="content-table-wrap">
            <table class="content-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Course</th>
                        <th>Student</th>
                        <th>Enrolled Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enrollments as $enrollment)
                        <tr>
                            <td>{{ $enrollment->id }}</td>
                            <td>{{ $enrollment->course?->code ? $enrollment->course->code . ' - ' . $enrollment->course->name : 'Unknown course' }}</td>
                            <td>
                                @if ($enrollment->student)
                                    {{ trim(($enrollment->student->fname ?? '') . ' ' . ($enrollment->student->mname ?? '') . ' ' . ($enrollment->student->lname ?? '')) ?: ($enrollment->student->username ?? 'Unknown student') }}
                                @else
                                    Unknown student
                                @endif
                            </td>
                            <td>{{ $enrollment->created_at->format('Y-m-d') }}</td>
                            <td>
                                <div class="table-actions">
                                    <span class="text-muted">Management removed</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center empty-row">No enrollments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-center">
            {{ $enrollments->links() }}
        </div>
    </div>
</section>
@endsection
