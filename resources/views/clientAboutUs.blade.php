@extends('format.layout')

@section('title', 'About Us - AMFC')

@section('content')
    <section class="entity-shell">
        <header class="entity-header">
            <div>
                <p class="entity-kicker">About</p>
                <h2>About Us</h2>
                <p class="entity-subtitle">A compact overview of what the AMFC site is meant to present.</p>
            </div>
            <div class="entity-actions">
                <a href="{{ route('profileRoute') }}" class="button-secondary">Profile</a>
                <a href="{{ route('studentHomePageRoute') }}" class="button-primary">Student Home</a>
            </div>
        </header>

        <div class="entity-body">
            <div class="stats-grid">
                <div class="card">
                    <h3>Mission</h3>
                    <p>To empower students and clients with knowledge and skills for success.</p>
                </div>
                <div class="card">
                    <h3>Vision</h3>
                    <p>To build a brighter future through education, service, and innovation.</p>
                </div>
                <div class="card">
                    <h3>Values</h3>
                    <p>Excellence, integrity, and consistent follow-through.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection