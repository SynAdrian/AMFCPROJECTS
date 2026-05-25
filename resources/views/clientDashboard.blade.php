@extends('format.layout')

@section('title', 'Dashboard - AMFC')

@section('content')
    <section class="entity-shell">
        <header class="entity-header">
            <div>
                <p class="entity-kicker">Dashboard</p>
                <h2>Client Dashboard</h2>
                <p class="entity-subtitle">A quick view of the pages you can jump to from here.</p>
            </div>
            <div class="entity-actions">
                <a href="{{ route('profileRoute') }}" class="button-primary">Open Profile</a>
                <a href="{{ route('aboutUsRoute') }}" class="button-secondary">About Us</a>
            </div>
        </header>

        <div class="entity-body">
            <div class="stats-grid">
                <div class="card">
                    <h3>Profile</h3>
                    <p>Review account details and preferences.</p>
                </div>
                <div class="card">
                    <h3>About Us</h3>
                    <p>See the mission, vision, and values behind the site.</p>
                </div>
                <div class="card">
                    <h3>Greeting</h3>
                    <p>Open the Laravel greeting page for a quick landing screen.</p>
                </div>
            </div>

            <div class="form-actions" style="margin-top: 1rem;">
                <a href="{{ route('greetingsRoute') }}" class="button-primary">Open Greeting Page</a>
                <a href="{{ url('/') }}" class="button-secondary">Back to Home</a>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection