@extends('format.layout')

@section('title', 'Student List')

@section('content')
    <h4 class="page-title">Student List</h4>
    <p>Total Students: {{ count($students) }}</p>

    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr>
                <th>Number of Students</th>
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
                        @if($student['age'] <= 19)
                            Freshman Student
                        @elseif($student['age'] == 20)
                            Sophomore
                        @elseif($student['age'] == 21)
                            Junior Student
                        @else
                            Senior Student
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No students available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection