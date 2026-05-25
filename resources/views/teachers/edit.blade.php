@extends('format.layout')

@section('title', 'Edit Teacher')

@section('content')
    <section class="student-form-wrapper">
        <div class="page-heading">
            <p class="eyebrow">Teacher Records</p>
            <h1>Edit Teacher</h1>
            <p>Update teacher details and linked account information.</p>
        </div>

        <form action="{{ route('teachers.update', $teacher->id) }}" method="POST" class="student-form">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username', $teacher->username) }}" required>
                    @error('username')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="fname">First Name</label>
                    <input type="text" id="fname" name="fname" value="{{ old('fname', $teacher->fname) }}">
                    @error('fname')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="mname">Middle Name</label>
                    <input type="text" id="mname" name="mname" value="{{ old('mname', $teacher->mname) }}">
                    @error('mname')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="lname">Last Name</label>
                    <input type="text" id="lname" name="lname" value="{{ old('lname', $teacher->lname) }}">
                    @error('lname')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                    <small style="color: #999;">Leave empty to keep current password</small>
                    @error('password')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation">
                </div>

                <div class="form-field">
                    <label for="contact_number">Contact Number</label>
                    <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number', $teacher->contact_number) }}" required>
                    @error('contact_number')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field form-field-full">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $teacher->email) }}" required>
                    @error('email')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field form-field-full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description', $teacher->description) }}</textarea>
                    @error('description')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="button-primary">Update Teacher</button>
                <a href="{{ route('teachers.index') }}" class="button-secondary">Back to Teacher List</a>
            </div>
        </form>
    </section>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection
