@extends('format.layout')

@section('title', 'Admin Dashboard')

@section('content')
    <section class="entity-shell">
        <header class="entity-header">
            <div>
                <p class="entity-kicker">Administration</p>
                <h2>Admin Dashboard</h2>
                <p class="entity-subtitle">System overview and account management hub.</p>
            </div>
            <div class="entity-actions">
                <a href="{{ route('students.create') }}" class="button-primary">Add Student</a>
                <a href="{{ route('teachers.create') }}" class="button-secondary">Add Teacher</a>
                <a href="{{ route('courses.create') }}" class="button-primary">Add Subject</a>
                <a href="{{ route('courses.index') }}" class="button-secondary">Subjects</a>
                <a href="{{ route('admin.enrollments.index') }}" class="button-primary">Enrollments</a>
                <a href="{{ route('admin.enrollments.create') }}" class="button-secondary">Enroll Student</a>
            </div>
        </header>

        <div class="entity-body">
            @if (! $teachersTableExists)
                <div class="flash-success" style="background: #fff8db; color: #6b4c00;">
                    The teachers table is missing. Run <strong>php artisan migrate</strong> to enable teacher management.
                </div>
            @endif

            <div class="stats-grid">
                <div class="card">
                    <h3>Total Students</h3>
                    <p>{{ $studentCount }}</p>
                </div>
                <div class="card">
                    <h3>Total Subjects</h3>
                    <p>{{ $courseCount }}</p>
                </div>
                <div class="card">
                    <h3>Total Teachers</h3>
                    <p>{{ $teacherCount }}</p>
                </div>
                <div class="card">
                    <h3>Total Users</h3>
                    <p>{{ $userCount }}</p>
                </div>
            </div>

            <div class="info-grid" style="margin-top: 1rem;">
                <article class="info-card">
                    <h3>Recent Students</h3>
                    <ul>
                        @forelse ($latestStudents as $student)
                            <li>{{ $student->username }} ({{ $student->email }})</li>
                        @empty
                            <li>No student records yet.</li>
                        @endforelse
                    </ul>
                    <div class="form-actions" style="margin-top: 0.75rem;">
                        <a href="{{ route('students.index') }}" class="button-secondary">View All Students</a>
                    </div>
                </article>

                <article class="info-card">
                    <h3>Subjects</h3>
                    <ul>
                        <li><strong>Total:</strong> {{ $courseCount }}</li>
                        @forelse ($latestCourses as $course)
                            <li>{{ $course->code }} - {{ $course->name }}</li>
                        @empty
                            <li>No subject records yet.</li>
                        @endforelse
                    </ul>
                    <div class="form-actions" style="margin-top: 0.75rem;">
                        <a href="{{ route('courses.create') }}" class="button-primary">Add Subject</a>
                        <a href="{{ route('courses.index') }}" class="button-secondary">View Subjects</a>
                    </div>
                </article>

                <article class="info-card">
                    <h3>Recent Teachers</h3>
                    <ul>
                        @forelse ($latestTeachers as $teacher)
                            <li>{{ $teacher->username }} ({{ $teacher->email }})</li>
                        @empty
                            <li>No teacher records yet.</li>
                        @endforelse
                    </ul>
                    <div class="form-actions" style="margin-top: 0.75rem;">
                        <a href="{{ route('teachers.index') }}" class="button-secondary">View All Teachers</a>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection
