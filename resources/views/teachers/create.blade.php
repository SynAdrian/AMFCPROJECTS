@extends('format.layout')

@section('title', 'Add Teacher')

@section('content')
    <section class="student-form-wrapper">
        <div class="page-heading">
            <p class="eyebrow">Teacher Records</p>
            <h1>Add Teacher</h1>
            <p>Fill in the teacher information below to create a linked teacher account.</p>
        </div>

        <form action="{{ route('teachers.store') }}" method="POST" class="student-form">
            @csrf

            <div class="form-grid">
                <div class="form-field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required>
                    @error('username')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="fname">First Name</label>
                    <input type="text" id="fname" name="fname" value="{{ old('fname') }}">
                    @error('fname')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="mname">Middle Name</label>
                    <input type="text" id="mname" name="mname" value="{{ old('mname') }}">
                    @error('mname')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="lname">Last Name</label>
                    <input type="text" id="lname" name="lname" value="{{ old('lname') }}">
                    @error('lname')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    @error('password')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>

                <div class="form-field">
                    <label for="contact_number">Contact Number</label>
                    <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number') }}" required>
                    @error('contact_number')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field form-field-full">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <span style="color: #d54a4a; font-size: 0.85rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-field form-field-full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="button-primary">Save Teacher</button>
                <a href="{{ route('teachers.index') }}" class="button-secondary">Back to Teacher List</a>
            </div>
        </form>
    </section>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection
