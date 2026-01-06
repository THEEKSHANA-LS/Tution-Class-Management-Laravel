@extends('layouts.app')

@section('content')
<h2>Edit Class</h2>

<form action="{{ route('classes.update', $class) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Class Name</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
               value="{{ old('name', $class->name) }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Subject</label>
        <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" 
               value="{{ old('subject', $class->subject) }}" required>
        @error('subject')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Teacher Name</label>
        <input type="text" name="teacher_name" class="form-control @error('teacher_name') is-invalid @enderror" 
               value="{{ old('teacher_name', $class->teacher_name) }}" required>
        @error('teacher_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Day of Week</label>
        <select name="day_of_week" class="form-select @error('day_of_week') is-invalid @enderror" required>
            <option value="">Select Day</option>
            <option value="Monday" {{ old('day_of_week', $class->day_of_week) == 'Monday' ? 'selected' : '' }}>Monday</option>
            <option value="Tuesday" {{ old('day_of_week', $class->day_of_week) == 'Tuesday' ? 'selected' : '' }}>Tuesday</option>
            <option value="Wednesday" {{ old('day_of_week', $class->day_of_week) == 'Wednesday' ? 'selected' : '' }}>Wednesday</option>
            <option value="Thursday" {{ old('day_of_week', $class->day_of_week) == 'Thursday' ? 'selected' : '' }}>Thursday</option>
            <option value="Friday" {{ old('day_of_week', $class->day_of_week) == 'Friday' ? 'selected' : '' }}>Friday</option>
            <option value="Saturday" {{ old('day_of_week', $class->day_of_week) == 'Saturday' ? 'selected' : '' }}>Saturday</option>
            <option value="Sunday" {{ old('day_of_week', $class->day_of_week) == 'Sunday' ? 'selected' : '' }}>Sunday</option>
        </select>
        @error('day_of_week')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Start Time</label>
            <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror" 
                   value="{{ old('start_time', $class->start_time) }}" required>
            @error('start_time')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">End Time</label>
            <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror" 
                   value="{{ old('end_time', $class->end_time) }}" required>
            @error('end_time')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                  rows="3">{{ old('description', $class->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('classes.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection