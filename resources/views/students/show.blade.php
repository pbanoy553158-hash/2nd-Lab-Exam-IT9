@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Student Details</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>Name:</strong> {{ $student->name }}</p>
            <p><strong>Email:</strong> {{ $student->email }}</p>
            <p><strong>Course:</strong> {{ $student->course }}</p>
            <p><strong>Year:</strong> {{ $student->year }}</p>
            <p><strong>Address:</strong> {{ $student->address ?? 'Not provided' }}</p>
        </div>
    </div>

    <a href="{{ route('students.index') }}" class="btn btn-secondary mt-3">← Back to List</a>
@endsection