@extends('format.layout')

@section('title', 'User Profile')

@section('content')
@if (!$user)
    <section class="entity-shell">
        <header class="entity-header">
            <div>
                <p class="entity-kicker">Profile</p>
                <h2>No User Found</h2>
            </div>
        </header>
        <div class="entity-body">
            <p class="entity-subtitle">Create a user first so the profile page can display account details.</p>
            <div class="form-actions">
                <a href="{{ route('users.create') }}" class="button-primary">Create User</a>
                <a href="{{ route('users.index') }}" class="button-secondary">Back to Users</a>
            </div>
        </div>
    </section>
@else
    <section class="entity-shell">
        <header class="entity-header">
            <div>
                <p class="entity-kicker">Profile</p>
                <h2>{{ $user->name }}</h2>
                <p class="entity-subtitle">{{ '@' . $user->username }}</p>
            </div>
        </header>

        <div class="entity-body">
            <div class="profile-hero">
                @if($user->profile && $user->profile->avatar)
                    <img src="{{ $user->profile->avatar }}" alt="Avatar" class="avatar-preview">
                @else
                    <div class="avatar-fallback">{{ strtoupper(substr($user->name ?? 'US', 0, 2)) }}</div>
                @endif

                <div>
                    <h3 class="profile-name">{{ $user->name }}</h3>
                    <p class="entity-subtitle profile-bio">{{ optional($user->profile)->bio ?: 'No bio provided yet.' }}</p>
                </div>
            </div>

            <div class="info-grid">
                <article class="info-card">
                    <h4>Account</h4>
                    <p><strong>User ID:</strong> {{ $user->id }}</p>
                    <p><strong>Name:</strong> {{ $user->name }}</p>
                    <p><strong>Username:</strong> {{ $user->username }}</p>
                    <p><strong>Joined:</strong> {{ optional($user->created_at)->format('Y-m-d H:i') ?? 'N/A' }}</p>
                </article>

                <article class="info-card">
                    <h4>Profile Details</h4>
                    <p><strong>Bio:</strong> {{ optional($user->profile)->bio ?? 'N/A' }}</p>
                    <p><strong>Avatar URL:</strong> {{ optional($user->profile)->avatar ?? 'N/A' }}</p>
                    <p><strong>Profile Created:</strong> {{ optional(optional($user->profile)->created_at)->format('Y-m-d H:i') ?? 'N/A' }}</p>
                    <p><strong>Last Updated:</strong> {{ optional(optional($user->profile)->updated_at)->format('Y-m-d H:i') ?? 'N/A' }}</p>
                </article>
            </div>

            <div class="form-actions">
                <a href="{{ route('users.index') }}" class="button-secondary">Back to Users</a>
                <a href="{{ route('users.edit', $user->id) }}" class="button-primary">Edit Profile</a>
            </div>
        </div>
    </section>
@endif
@endsection
