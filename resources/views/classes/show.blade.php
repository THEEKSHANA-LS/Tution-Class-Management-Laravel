@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $class->name }}</h2>
    <div>
        <a href="{{ route('classes.edit', $class) }}" class="btn btn-warning">Edit Class</a>
        <a href="{{ route('classes.index') }}" class="btn btn-secondary">Back to Classes</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Class Details</h5>
        <table class="table table-borderless">
            <tr>
                <th width="200">Subject:</th>
                <td>{{ $class->subject }}</td>
            </tr>
            <tr>
                <th>Teacher:</th>
                <td>{{ $class->teacher_name }}</td>
            </tr>
            <tr>
                <th>Day:</th>
                <td><span class="badge bg-primary">{{ $class->day_of_week }}</span></td>
            </tr>
            <tr>
                <th>Time:</th>
                <td>{{ $class->start_time }} - {{ $class->end_time }}</td>
            </tr>
            <tr>
                <th>Description:</th>
                <td>{{ $class->description ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Enrolled Students ({{ $class->students->count() }})</h5>
        
        @if($class->students->count() > 0)
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Grade</th>
                    <th>Enrollment Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($class->students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td><span class="badge bg-info">{{ $student->grade }}</span></td>
                    <td>{{ $student->enrollment_date->format('Y-m-d') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="text-muted">No students enrolled in this class yet.</p>
        @endif
    </div>
</div>
@endsection