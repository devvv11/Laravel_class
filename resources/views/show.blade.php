@extends('layouts.layout')

@section('title', 'Student Subject Choice Details')

@section('content')
    <h2>Student Elective Details</h2>

    <table border="1" cellpadding="10">
        <tr><th>Name</th><td>{{ $student['name'] }}</td></tr>
        <tr><th>Email</th><td>{{ $student['email'] }}</td></tr>
        <tr><th>Enrollment No</th><td>{{ $student['enrollment_no'] }}</td></tr>
        <tr><th>Elective Subject</th><td>{{ $student['elective_subject'] }}</td></tr>
    </table>

    <br>
    <a href="{{ route('choose_elective') }}">Go Back</a>
@endsection