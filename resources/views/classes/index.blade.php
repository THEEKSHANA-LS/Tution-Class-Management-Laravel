@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Classes</h2>
    <a href="{{ route('classes.create') }}" class="btn btn-primary">Add New Class</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Subject</th>
            <th>Teacher</th>
            <th>Day</th>
            <th>Time</th>
            <th>Students</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($classes as $class)
        <tr>
            <td>{{ $class->name }}</td>
            <td>{{ $class->subject }}</td>
            <td>{{ $class->teacher_name }}</td>
            <td><span class="badge bg-primary">{{ $class->day_of_week }}</span></td>
            <td>{{ $class->start_time }} - {{ $class->end_time }}</td>
            <td>{{ $class->students_count }}</td>
            <td>
                <a href="{{ route('classes.show', $class) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('classes.edit', $class) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('classes.destroy', $class) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">No classes found</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection