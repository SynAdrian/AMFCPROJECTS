@extends('format.layout')

@section('title', 'Create New User')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Account Setup</p>
            <h2>Create New User</h2>
        </div>
    </header>

    <div class="entity-body">
        @if ($errors->any())
            <div class="flash-error">
                Please fix the following errors:
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.store') }}" method="POST" class="form-shell">
            @csrf

            <h3 class="form-title">Account Information</h3>
            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter full name" required>
                </div>

                <div class="form-field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Enter username" required>
                </div>

                <div class="form-field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Minimum 8 characters" required>
                </div>

                <div class="form-field">
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password" required>
                </div>

                <div class="form-field">
                    <label for="role">Role</label>
                    <select id="role" name="role">
                        <option value="user" {{ old('role', 'user') === 'user' ? 'selected' : '' }}>User</option>
                        <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Student</option>
                        <option value="teacher" {{ old('role') === 'teacher' ? 'selected' : '' }}>Teacher</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <div class="form-field form-field-full">
                    <label for="bio">Bio</label>
                    <textarea id="bio" name="bio" rows="4" placeholder="Tell us about this user">{{ old('bio') }}</textarea>
                </div>

                <div class="form-field form-field-full">
                    <label for="avatar">Avatar URL</label>
                    <input type="text" id="avatar" name="avatar" value="{{ old('avatar') }}" placeholder="https://example.com/avatar.jpg">
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('users.index') }}" class="button-secondary">Cancel</a>
                <button type="submit" class="button-primary">Create User</button>
            </div>
        </form>
    </div>
</section>
@endsection
