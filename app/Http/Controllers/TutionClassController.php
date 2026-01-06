<?php

// app/Http/Controllers/ClassController.php
namespace App\Http\Controllers;

use App\Models\TutionClass;
use Illuminate\Http\Request;

class TutionClassController extends Controller
{
    public function index()
    {
        $classes = TutionClass::withCount('students')->get();
        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        return view('classes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'teacher_name' => 'required|string|max:255',
            'day_of_week' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'description' => 'nullable|string'
        ]);

        TutionClass::create($validated);
        return redirect()->route('classes.index')
            ->with('success', 'Class created successfully');
    }

    public function show(TutionClass $class)
    {
        $class->load('students');
        return view('classes.show', compact('class'));
    }

    public function edit(TutionClass $class)
    {
        return view('classes.edit', compact('class'));
    }

    public function update(Request $request, TutionClass $class)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'teacher_name' => 'required|string|max:255',
            'day_of_week' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'required',
            'description' => 'nullable|string'
        ]);

        $class->update($validated);
        return redirect()->route('classes.index')
            ->with('success', 'Class updated successfully');
    }

    public function destroy(TutionClass $class)
    {
        $class->delete();
        return redirect()->route('classes.index')
            ->with('success', 'Class deleted successfully');
    }
}