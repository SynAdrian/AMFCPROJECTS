@extends('format.layout')

@section('title', 'Teacher Dashboard')

@section('content')
    <section class="entity-shell">
        <header class="entity-header">
            <div>
                <p class="entity-kicker">Teacher</p>
                <h2>Teacher Dashboard</h2>
                <p class="entity-subtitle">Access class management tools and review your profile information.</p>
            </div>
            <div class="entity-actions">
                {{-- Posts management removed --}}
            </div>
        </header>

        <div class="entity-body">
            @if ($teacher)
                <div class="stats-grid">
                    <div class="card">
                        <h3>Name</h3>
                        <p>{{ trim(($teacher->fname ?? '') . ' ' . ($teacher->lname ?? '')) ?: $teacher->username }}</p>
                    </div>
                    <div class="card">
                        <h3>Username</h3>
                        <p>{{ $teacher->username }}</p>
                    </div>
                    <div class="card">
                        <h3>Email</h3>
                        <p>{{ $teacher->email }}</p>
                    </div>
                </div>
            @else
                <div class="flash-success" style="background: #fff8db; color: #6b4c00;">
                    Teacher profile details were not found for this account.
                </div>
            @endif
        </div>
    </section>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection
