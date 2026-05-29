@extends('format.layout')

@section('content')
<section class="student-list-shell">
    <header class="student-list-heading">
        <div class="student-list-toolbar">
            <div>
                <p class="page-heading eyebrow">Administration</p>
                <h1>Enrollments</h1>
                <p class="student-list-count"><strong>{{ $enrollments->total() }}</strong> enrollment record(s)</p>
            </div>
            <div class="entity-actions">
                <a href="{{ route('admin.enrollments.create') }}" class="button-primary">New Enrollment</a>
            </div>
        </div>

        @if (session('success'))
            <div class="flash-success">{{ session('success') }}</div>
        @endif
    </header>

    <div class="student-table-wrap">
        <table class="student-table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Enrolled At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($enrollments as $enrollment)
                    <tr>
                        <td class="student-name-cell">
                            {{ $enrollment->student->fname }} {{ $enrollment->student->lname }}
                            @if(optional($enrollment->student->degree)->name)
                                <div class="student-description">{{ optional($enrollment->student->degree)->name }}</div>
                            @endif
                        </td>
                        <td>{{ $enrollment->course->code }}</td>
                        <td>{{ $enrollment->created_at->format('M d, Y h:i A') }}</td>
                        <td>
                            <form class="inline-action-form" action="{{ route('admin.enrollments.destroy', $enrollment->id) }}" method="POST" onsubmit="return confirm('Remove this enrollment?');">
                                @csrf
                                @method('DELETE')
                                <div class="table-actions">
                                    <button class="button-danger" type="submit">Remove</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-row">No enrollments yet. Create the first one using the button above.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:1rem;">
        {{ $enrollments->links() }}
    </div>
</section>
@endsection
