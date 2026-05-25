@extends('format.layout')

@section('title', 'Teacher Details')

@section('content')
    <section class="page-heading student-detail-heading">
        <p class="eyebrow">Teacher Profile</p>
        <h1>Teacher Details</h1>
        <p>Complete information for this teacher account.</p>
    </section>

    <section class="student-detail-shell">
        <div class="student-detail-banner">
            <div class="student-detail-avatar" aria-hidden="true">
                {{ strtoupper(substr($teacher->fname ?? $teacher->username, 0, 1)) }}{{ strtoupper(substr($teacher->lname ?? 'T', 0, 1)) }}
            </div>
            <div class="student-detail-title-wrap">
                <h2>{{ trim(($teacher->fname ?? '') . ' ' . ($teacher->mname ?? '') . ' ' . ($teacher->lname ?? '')) ?: $teacher->username }}</h2>
                <p class="student-degree-pill">Teacher Account</p>
            </div>
        </div>

        <div class="student-detail-grid">
            <article class="student-detail-card">
                <h3>Profile Information</h3>
                <dl>
                    <div class="detail-row">
                        <dt>Username</dt>
                        <dd>{{ $teacher->username }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>First Name</dt>
                        <dd>{{ $teacher->fname ?: 'N/A' }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Last Name</dt>
                        <dd>{{ $teacher->lname ?: 'N/A' }}</dd>
                    </div>
                </dl>
            </article>

            <article class="student-detail-card">
                <h3>Contact Information</h3>
                <dl>
                    <div class="detail-row">
                        <dt>Contact Number</dt>
                        <dd>{{ $teacher->contact_number }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Email</dt>
                        <dd>{{ $teacher->email }}</dd>
                    </div>
                </dl>
            </article>

            <article class="student-detail-card student-detail-card-wide">
                <h3>Description</h3>
                <p>{{ $teacher->description ?: 'No description provided.' }}</p>
            </article>
        </div>

        <div class="form-actions student-detail-actions">
            <a href="{{ route('teachers.edit', $teacher->id) }}" class="button-primary">Edit Teacher</a>
            <a href="{{ route('teachers.index') }}" class="button-secondary">Back to Teacher List</a>
        </div>
    </section>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection
