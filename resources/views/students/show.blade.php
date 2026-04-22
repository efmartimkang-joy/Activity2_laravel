@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Student Details</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Student ID:</th>
                        <td>{{ $student->student_id }}</td>
                    </tr>
                    <tr>
                        <th>Full Name:</th>
                        <td>{{ $student->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Course:</th>
                        <td>{{ $student->course }}</td>
                    </tr>
                    <tr>
                        <th>Year Level:</th>
                        <td>{{ $student->year_level }}</td>
                    </tr>
                    <tr>
                        <th>Email Address:</th>
                        <td>{{ $student->email }}</td>
                    </tr>
                    <tr>
                        <th>Registered Date:</th>
                        <td>{{ $student->created_at->format('F d, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Last Updated:</th>
                        <td>{{ $student->updated_at->format('F d, Y h:i A') }}</td>
                    </tr>
                </table>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit Student</a>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection