@extends('format.layout')

@section('title', 'Users List')

@section('content')
<section class="entity-shell">
    <header class="entity-header">
        <div>
            <p class="entity-kicker">Accounts</p>
            <h2>Users</h2>
        </div>
        <div class="entity-actions">
            <a href="{{ route('users.create') }}" class="button-primary">Add User</a>
        </div>
    </header>

    <div class="entity-body">
        <div class="content-table-wrap">
            <table class="content-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Profile Bio</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->role }}</td>
                            <td>
                                @if($user->profile && $user->profile->bio)
                                    {{ \Illuminate\Support\Str::limit($user->profile->bio, 70) }}
                                @else
                                    <span class="text-muted">No bio</span>
                                @endif
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('users.show', $user->id) }}" class="button-secondary action-link">View</a>
                                    <a href="{{ route('users.edit', $user->id) }}" class="button-primary action-link">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center empty-row">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-center">
            {{ $users->links() }}
        </div>
    </div>
</section>
@endsection
