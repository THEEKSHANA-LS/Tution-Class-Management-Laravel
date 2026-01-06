@extends('layouts.app')

@section('content')
<h2>Edit Student</h2>

<form action="{{ route('students.update', $student) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Student Name</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
               value="{{ old('name', $student->name) }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
               value="{{ old('email', $student->email) }}" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
               value="{{ old('phone', $student->phone) }}" required>
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Grade</label>
        <select name="grade" class="form-select @error('grade') is-invalid @enderror" required>
            <option value="">Select Grade</option>
            <option value="Grade 6" {{ old('grade', $student->grade) == 'Grade 6' ? 'selected' : '' }}>Grade 6</option>
            <option value="Grade 7" {{ old('grade', $student->grade) == 'Grade 7' ? 'selected' : '' }}>Grade 7</option>
            <option value="Grade 8" {{ old('grade', $student->grade) == 'Grade 8' ? 'selected' : '' }}>Grade 8</option>
            <option value="Grade 9" {{ old('grade', $student->grade) == 'Grade 9' ? 'selected' : '' }}>Grade 9</option>
            <option value="Grade 10" {{ old('grade', $student->grade) == 'Grade 10' ? 'selected' : '' }}>Grade 10</option>
            <option value="Grade 11" {{ old('grade', $student->grade) == 'Grade 11' ? 'selected' : '' }}>Grade 11</option>
            <option value="O/L" {{ old('grade', $student->grade) == 'O/L' ? 'selected' : '' }}>O/L</option>
            <option value="A/L" {{ old('grade', $student->grade) == 'A/L' ? 'selected' : '' }}>A/L</option>
        </select>
        @error('grade')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Class</label>
        <select name="class_id" class="form-select @error('class_id') is-invalid @enderror" required>
            <option value="">Select Class</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}" 
                    {{ old('class_id', $student->class_id) == $class->id ? 'selected' : '' }}>
                    {{ $class->name }} - {{ $class->subject }}
                </option>
            @endforeach
        </select>
        @error('class_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Enrollment Date</label>
        <input type="date" name="enrollment_date" class="form-control @error('enrollment_date') is-invalid @enderror" 
               value="{{ old('enrollment_date', $student->enrollment_date->format('Y-m-d')) }}" required>
        @error('enrollment_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Update Student</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection