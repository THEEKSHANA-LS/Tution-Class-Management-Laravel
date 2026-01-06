<?php

// app/Http/Controllers/StudentController.php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\TutionClass;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    //category index with filtering based on class and grade
    public function index(Request $request)
    {
        $query = Student::with('classModel');
        
        if ($request->has('class_id') && $request->class_id != '') {
            $query->where('class_id', $request->class_id);
        }
        
        if ($request->has('grade') && $request->grade != '') {
            $query->where('grade', $request->grade);
        }
        
        $students = $query->get();
        $classes = TutionClass::all();
        $grades = Student::distinct()->pluck('grade'); // Get unique grades
        
        return view('students.index', compact('students', 'classes', 'grades'));
    }

    public function create()
    {
        $classes = TutionClass::all();
        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students',
            'phone' => 'required|string|max:20',
            'grade' => 'required|string|max:50',
            'class_id' => 'required|exists:classes,id',
            'enrollment_date' => 'required|date'
        ]);

        Student::create($validated);
        return redirect()->route('students.index')
            ->with('success', 'Student added successfully');
    }

    public function edit(Student $student)
    {
        $classes = TutionClass::all();
        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'required|string|max:20',
            'grade' => 'required|string|max:50',
            'class_id' => 'required|exists:classes,id',
            'enrollment_date' => 'required|date'
        ]);

        $student->update($validated);
        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully');
    }
}