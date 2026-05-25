@extends('format.layout')

@section('title', 'Student List')

@section('content')
    <section class="entity-shell">
        <header class="entity-header">
            <div>
                <p class="entity-kicker">Home</p>
                <h2>Student Overview</h2>
                <p class="entity-subtitle">A quick view of the sample student population.</p>
            </div>
            <div class="entity-actions">
                <span class="badge-soft">{{ count($students) }} students</span>
            </div>
        </header>

        <div class="entity-body">
            <div class="content-table-wrap">
                <table class="content-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Student Name</th>
                            <th>Age</th>
                            <th>Course / Program</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $student['name'] }}</td>
                                <td>{{ $student['age'] }}</td>
                                <td>{{ $student['course'] }}</td>
                                <td>
                                    @if($student['age'] == 19)
                                        Freshman Student
                                    @elseif($student['age'] == 20)
                                        Sophomore
                                    @elseif($student['age'] == 21)
                                        Junior Student
                                    @elseif($student['age'] == 22)
                                        Senior Student
                                    @else
                                        Irregular
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center empty-row">No students available.</td>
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