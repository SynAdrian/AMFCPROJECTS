@extends('format.layout')

@section('title', 'Course Details')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Course Overview</p>
            <h2>{{ $course->name }}</h2>
            <p class="entity-subtitle">{{ $course->code }}</p>
        </div>
        <div class="entity-actions">
            <span class="badge-soft">{{ $course->students->count() }} students</span>
        </div>
    </header>

    <div class="entity-body">
        <div class="info-grid">
            <article class="info-card">
                <h4>Course Details</h4>
                <p><strong>Code:</strong> {{ $course->code }}</p>
                <p><strong>Name:</strong> {{ $course->name }}</p>
                <p><strong>Created:</strong> {{ $course->created_at->format('Y-m-d') }}</p>
            </article>
            <article class="info-card">
                <h4>Description</h4>
                <p>{{ $course->description ?: 'No description added yet.' }}</p>
            </article>
        </div>

        @if($course->students->count() > 0)
            <h3 class="form-title">Enrolled Students</h3>
            <div class="content-table-wrap">
                <table class="content-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($course->students as $student)
                            <tr>
                                <td>{{ trim(($student->fname ?? '') . ' ' . ($student->mname ?? '') . ' ' . ($student->lname ?? '')) ?: ($student->username ?? 'Unknown student') }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->contact_number }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="form-actions">
            <a href="{{ route('courses.index') }}" class="button-secondary">Back to Courses</a>
            <span class="text-muted" style="margin-left:1rem;">Management disabled</span>
        </div>
    </div>
</section>
@endsection
