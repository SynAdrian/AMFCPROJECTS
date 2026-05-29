@php
    $isEdit = isset($student);
    $formAction = $isEdit ? route('students.update', $student->id) : route('students.store');
    $formTitle = $isEdit ? 'Edit Student' : 'Add Student';
    $submitLabel = $isEdit ? 'Update Student' : 'Save Student';
    $fieldValue = fn ($field, $default = '') => request()->input($field, old($field, $isEdit ? ($student->{$field} ?? $default) : $default));
@endphp

<section class="student-form-wrapper">
    <div class="page-heading">
        <p class="eyebrow">Student Records</p>
        <h1>{{ $formTitle }}</h1>
        <p>{{ $isEdit ? 'Update the student details below.' : 'Fill in the student information below.' }}</p>
    </div>

    <form method="POST" action="{{ $formAction }}" class="student-form ajax-student-form" data-ajax-form="jquery" data-submit-url="{{ $formAction }}" data-submit-method="POST">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="form-grid">
            <div class="form-field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ $fieldValue('username') }}" required>
                @error('username')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-field">
                <label for="fname">First Name</label>
                <input type="text" id="fname" name="fname" value="{{ $fieldValue('fname') }}">
                @error('fname')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-field">
                <label for="mname">Middle Name</label>
                <input type="text" id="mname" name="mname" value="{{ $fieldValue('mname') }}">
                @error('mname')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-field">
                <label for="lname">Last Name</label>
                <input type="text" id="lname" name="lname" value="{{ $fieldValue('lname') }}">
                @error('lname')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" {{ $isEdit ? '' : 'required' }}>
                @if ($isEdit)
                    <small style="color: #999;">Leave empty to keep current password</small>
                @endif
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-field">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" {{ $isEdit ? '' : 'required' }}>
            </div>

            <div class="form-field">
                <label for="contact_number">Contact Number</label>
                <input type="text" id="contact_number" name="contact_number" value="{{ $fieldValue('contact_number') }}" required>
                @error('contact_number')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-field form-field-full">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ $fieldValue('email') }}" required>
                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-field form-field-full">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ $fieldValue('description') }}</textarea>
                @error('description')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-field form-field-full">
                <label for="degree_id">Degree Program</label>
                <select id="degree_id" name="degree_id">
                    <option value="" {{ old('degree_id', $isEdit ? $student->degree_id : null) ? '' : 'selected' }}>-- Select a Degree Program --</option>
                    @foreach ($degrees as $degree)
                        <option value="{{ $degree->id }}" {{ (string) old('degree_id', $isEdit ? $student->degree_id : '') === (string) $degree->id ? 'selected' : '' }}>{{ $degree->name }}</option>
                    @endforeach
                </select>
                @error('degree_id')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="button-primary">{{ $submitLabel }}</button>
            <a href="{{ route('students.index') }}" class="button-secondary ajax-modal-close">Back to Student List</a>
        </div>
    </form>
</section>
