@extends('format.layout')

@section('title', 'Edit Degree')

@section('content')
    <section class="entity-shell">
        <header class="entity-header">
            <div>
                <p class="entity-kicker">Degree Management</p>
                <h2>Edit Degree</h2>
                <p class="entity-subtitle">Update the selected degree name.</p>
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

            <form action="{{ route('degrees.update', $degree->id) }}" method="POST" class="form-shell">
                @csrf
                @method('PUT')

                <h3 class="form-title">Degree Information</h3>
                <div class="form-grid">
                    <div class="form-field form-field-full">
                        <label for="name">Degree Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $degree->name) }}" placeholder="e.g., Bachelor of Science in Computer Science" required>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('degrees.index') }}" class="button-secondary">Cancel</a>
                    <button type="submit" class="button-primary">Update Degree</button>
                </div>
            </form>
        </div>
    </section>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection