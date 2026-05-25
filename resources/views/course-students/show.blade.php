@extends('format.layout')

@section('title', 'Enrollment Details')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Enrollment Record</p>
            <h2>Enrollment Details</h2>
        </div>
    </header>

    <div class="entity-body">
        <div class="info-grid">
            <article class="info-card">
                <h4>Course Information</h4>
                <p><strong>Code:</strong> {{ $enrollment->course?->code ?? 'Unknown course' }}</p>
                <p><strong>Name:</strong> {{ $enrollment->course?->name ?? 'Unknown course' }}</p>
                <p><strong>Description:</strong> {{ $enrollment->course?->description ?? 'N/A' }}</p>
            </article>

            <article class="info-card">
                <h4>Student Information</h4>
                <p><strong>Name:</strong>
                    @if ($enrollment->student)
                        {{ trim(($enrollment->student->fname ?? '') . ' ' . ($enrollment->student->mname ?? '') . ' ' . ($enrollment->student->lname ?? '')) ?: ($enrollment->student->username ?? 'Unknown student') }}
                    @else
                        Unknown student
                    @endif
                </p>
                <p><strong>Email:</strong> {{ $enrollment->student?->email ?? 'N/A' }}</p>
                <p><strong>Contact:</strong> {{ $enrollment->student?->contact_number ?? 'N/A' }}</p>
            </article>
        </div>

        <article class="info-card" style="margin-bottom: 1rem;">
            <h4>Enrollment Timeline</h4>
            <p><strong>Enrolled Date:</strong> {{ $enrollment->created_at->format('Y-m-d H:i') }}</p>
            <p><strong>Last Updated:</strong> {{ $enrollment->updated_at->format('Y-m-d H:i') }}</p>
        </article>

        <div class="form-actions">
            <a href="{{ route('course-students.index') }}" class="button-secondary">Back to Enrollments</a>
            <span class="text-muted" style="margin-left:1rem;">Management disabled</span>
        </div>
    </div>
</section>
@endsection
