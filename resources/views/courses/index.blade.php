@extends('format.layout')

@section('title', 'Courses')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Academics</p>
            <h2>Courses</h2>
        </div>
        <div class="entity-actions">
            <span class="badge-soft">Courses management disabled</span>
        </div>
    </header>

    <div class="entity-body">
        @if ($message = Session::get('success'))
            <div class="flash-success">{{ $message }}</div>
        @endif

        <div class="content-table-wrap">
            <table class="content-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Students</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->code }}</td>
                            <td>{{ $course->name }}</td>
                            <td><span class="badge-soft">{{ $course->students->count() }}</span></td>
                            <td>
                                <div class="table-actions">
                                    <span class="text-muted">Management removed</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center empty-row">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-center">
            {{ $courses->links() }}
        </div>
    </div>
</section>
@endsection
