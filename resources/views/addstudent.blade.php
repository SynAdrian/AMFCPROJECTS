@extends('format.layout')

@section('title', 'Student Page')

@section('content')
    @include('students.partials._form', ['degrees' => $degrees])
@endsection
@section('footer')
    <p>&copy; {{ date('Y') }} AMFC. All rights reserved.</p>
@endsection
