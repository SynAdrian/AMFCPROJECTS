@extends('format.layout')

@section('title', 'Teacher List')

@section('content')
    <section class="entity-shell">
        <header class="entity-header">
            <div>
                <p class="entity-kicker">Teacher Management</p>
                <h2>Teacher Directory</h2>
                <p class="entity-subtitle">Manage teacher records and linked user accounts.</p>
            </div>
            <div class="entity-actions">
                <a href="{{ route('teachers.create') }}" class="button-primary">Add Teacher</a>
            </div>
        </header>

        <div class="entity-body">
            @if (session('message'))
                <div class="flash-success">{{ session('message') }}</div>
            @endif

            <div class="content-table-wrap">
                <table class="content-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Username</th>
                            <th>Contact Number</th>
                            <th>Email</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($teachers as $teacher)
                            <tr>
                                <td>{{ $teachers->firstItem() + $loop->index }}</td>
                                <td>{{ $teacher->username }}</td>
                                <td>{{ $teacher->contact_number }}</td>
                                <td>{{ $teacher->email }}</td>
                                <td>{{ $teacher->description ?? 'N/A' }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('teachers.show', $teacher->id) }}" class="button-secondary action-link">View</a>
                                        <a href="{{ route('teachers.edit', $teacher->id) }}" class="button-primary action-link">Edit</a>
                                        <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="inline-action-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="button-danger action-link" onclick="return confirm('Delete this teacher record?');">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center empty-row">No teachers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-center">
                {{ $teachers->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </section>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection
