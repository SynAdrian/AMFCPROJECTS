@extends('format.layout')

@section('title', 'Student Dashboard')

@section('content')
    <section class="entity-shell">
        <header class="entity-header">
            <div>
                <p class="entity-kicker">Student</p>
                <h2>Student Dashboard</h2>
                <p class="entity-subtitle">Welcome back. Review your account details and browse your academic pages.</p>
            </div>
            <div class="entity-actions">
                <a href="{{ route('dashboard.student') }}" class="button-primary">Refresh</a>
            </div>
        </header>

        <div class="entity-body">
            @if ($student)
                <div class="stats-grid">
                    <div class="card">
                        <h3>Username</h3>
                        <p>{{ $student->username }}</p>
                    </div>
                    <div class="card">
                        <h3>Degree</h3>
                        <p>{{ $student->degree?->name ?? 'Not assigned' }}</p>
                    </div>
                    <div class="card">
                        <h3>Email</h3>
                        <p>{{ $student->email }}</p>
                    </div>
                </div>
            @else
                <div class="flash-success" style="background: #fff8db; color: #6b4c00;">
                    Student profile details were not found for this account.
                </div>
            @endif
        </div>
    </section>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection
