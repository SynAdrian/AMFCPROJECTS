@extends('format.layout')
@section('title', 'Edit Student')
@section('content')
    @include('students.partials._form', ['student' => $student, 'degrees' => $degrees])
@endsection
@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection
