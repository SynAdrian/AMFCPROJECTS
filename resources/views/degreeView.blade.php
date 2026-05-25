@extends('format.layout')

@section('title', 'Degree List')

@section('content')
    <section class="entity-shell">
        <header class="entity-header">
            <div>
                <p class="entity-kicker">Degree Management</p>
                <h2>Degrees</h2>
            </div>
            <div class="entity-actions">
                <a href="{{ route('degrees.create') }}" class="button-primary">Add Degree</a>
            </div>
        </header>

        <div class="entity-body">
            <div class="student-list-toolbar" style="margin-top: 0;">
                <p class="student-list-count">Total: <strong>{{ count($degrees) }}</strong> degree(s)</p>
            </div>

            <div class="content-table-wrap">
                <table class="content-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Degree Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($degrees as $index => $degree)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $degree->name }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('degrees.edit', $degree->id) }}" class="button-primary action-link">Edit</a>
                                        <form action="{{ route('degrees.destroy', $degree->id) }}" method="POST" class="inline-action-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="button-danger action-link" onclick="return confirm('Delete this degree?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center empty-row">No degrees found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection
                    