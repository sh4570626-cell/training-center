<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('students', 'email')->ignore($student?->id)],
            'phone' => 'nullable|string|max:20',
            'course_id' => 'required|exists:courses,id',
        ];
    }

    public function index(Request $request)
    {
        $students = Student::with('course') // eager loading
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->course_id, fn ($q, $c) => $q->where('course_id', $c))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $courses = Course::orderBy('title')->get();

        return view('students.index', compact('students', 'courses'));
    }

    public function create()
    {
        $courses = Course::orderBy('title')->get();
        return view('students.create', compact('courses'));
    }

    public function store(Request $request)
    {
        Student::create($request->validate($this->rules()));
        return redirect()->route('students.index')->with('success', 'Student registered successfully.');
    }

    public function show(Student $student)
    {
        return redirect()->route('students.edit', $student);
    }

    public function edit(Student $student)
    {
        $courses = Course::orderBy('title')->get();
        return view('students.edit', compact('student', 'courses'));
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules($student)));
        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
