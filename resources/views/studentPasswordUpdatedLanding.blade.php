@extends('format.layout')

@section('title', 'Password Updated')

@section('content')
    <section class="entity-shell">
        <header class="entity-header">
            <div>
                <p class="entity-kicker">Account Security</p>
                <h2>Password Updated Successfully</h2>
                <p class="entity-subtitle">Your student account is now secured with your new password.</p>
            </div>
            <div class="entity-actions">
                <span class="badge-soft">Student Portal</span>
            </div>
        </header>

        <div class="entity-body">
            @if (session('status'))
                <div class="flash-success">{{ session('status') }}</div>
            @endif

            <div class="info-grid">
                <article class="info-card">
                    <h4>Student Name</h4>
                    <p>{{ trim(($student->fname ?? '') . ' ' . ($student->mname ?? '') . ' ' . ($student->lname ?? '')) ?: ($student->username ?? $user->username ?? 'N/A') }}</p>
                </article>

                <article class="info-card">
                    <h4>Username</h4>
                    <p>{{ $student->username ?? $user->username ?? 'N/A' }}</p>
                </article>

                <article class="info-card">
                    <h4>Email</h4>
                    <p>{{ $student->email ?? $user->email ?? 'N/A' }}</p>
                </article>

                <article class="info-card">
                    <h4>Contact Number</h4>
                    <p>{{ $student->contact_number ?? 'N/A' }}</p>
                </article>

                <article class="info-card">
                    <h4>Degree Program</h4>
                    <p>{{ $student->degree?->name ?? 'Not assigned' }}</p>
                </article>

                <article class="info-card">
                    <h4>What to do next</h4>
                    <p>Continue to your home page to view announcements and quick student details.</p>
                </article>

                <article class="info-card">
                    <h4>Keep your account safe</h4>
                    <p>Do not share your password and update it regularly to protect your account.</p>
                </article>
            </div>

            <div class="form-actions">
                <a href="{{ route('studentHomePageRoute') }}" class="button-primary">Go to Student Home</a>
                <a href="{{ route('studentPageRoute') }}" class="button-secondary">Open Student List</a>
                <form method="POST" action="{{ route('logout.request') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="button-danger">Log Out</button>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection
