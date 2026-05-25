@extends('format.layout')

@section('title', 'Edit User Profile')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Account Management</p>
            <h2>Edit User Profile</h2>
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

        <form action="{{ route('users.update', $user->id) }}" method="POST" class="form-shell">
            @csrf
            @method('PUT')

            <h3 class="form-title">Update User Information</h3>
            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required>
                </div>

                <div class="form-field">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" placeholder="Leave blank to keep current password">
                </div>

                <div class="form-field">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter new password">
                </div>

                <div class="form-field">
                    <label for="role">Role</label>
                    <select id="role" name="role">
                        <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User</option>
                        <option value="student" {{ old('role', $user->role) === 'student' ? 'selected' : '' }}>Student</option>
                        <option value="teacher" {{ old('role', $user->role) === 'teacher' ? 'selected' : '' }}>Teacher</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <div class="form-field form-field-full">
                    <label for="bio">Bio</label>
                    <textarea id="bio" name="bio" rows="4">{{ old('bio', optional($user->profile)->bio ?? '') }}</textarea>
                </div>

                <div class="form-field form-field-full">
                    <label for="avatar">Avatar URL</label>
                    <input type="text" id="avatar" name="avatar" value="{{ old('avatar', optional($user->profile)->avatar ?? '') }}" placeholder="https://example.com/avatar.jpg">
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('users.show', $user->id) }}" class="button-secondary">Cancel</a>
                <button type="submit" class="button-primary">Update Profile</button>
            </div>
        </form>
    </div>
</section>
@endsection
