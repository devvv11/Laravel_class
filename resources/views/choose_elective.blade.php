@extends('layouts.layout')

@section('title', 'Choose Elective')

@section('content')
    <h2>Choose Your Elective Subject</h2>

    <!-- Display success message -->
    @if(session('success'))
        <pre>{{ session('success') }}</p>
    @endif

    <!-- Display validation errors -->
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <!-- Form to submit student details -->
    <form action="{{route('store')}}" method="POST">
        @csrf
        <x-form-group label="Name" name="name" type="text" />
        <x-form-group label="Email" name="email" type="email" />
        <x-form-group label="Enrollment No" name="enrollment_no" type="text" />
        <x-form-group label="Elective Subject" name="elective_subject" type="select" :options="['Data Science', 'Cloud Computing', 'IoT', 'NLP']" />

        <button type="submit">Submit</button>
    </form>
@endsection
