<div
    id="student-list-panel"
    class="entity-body"
    data-current-url="{{ $students->url($students->currentPage()) }}"
>
    @if (session('message') || isset($message))
        <div class="flash-success" role="status" aria-live="polite">
            {{ $message ?? session('message') }}
        </div>
    @endif

    <div class="student-list-toolbar" style="margin-top: 0;">
        <p class="student-list-count">
            <strong>{{ $students->total() }}</strong> student{{ $students->total() === 1 ? '' : 's' }} found
        </p>
    </div>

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
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $students->firstItem() + $loop->index }}</td>
                        <td class="student-name-cell">{{ $student->username }}</td>
                        <td>{{ $student->contact_number }}</td>
                        <td>{{ $student->email }}</td>
                        <td class="student-description">{{ $student->description ?? 'N/A' }}</td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('students.show', $student->id) }}" class="button-secondary action-link js-student-view">View</a>
                                <a href="{{ route('students.edit', $student->id) }}" class="button-primary action-link js-student-edit">Edit</a>
                                <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="inline-action-form js-student-delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button-danger action-link">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center empty-row">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-center js-student-pagination">
        {{ $students->links('pagination::bootstrap-5') }}
    </div>
</div>
