<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseStudent;
use App\Models\Course;
use App\Models\Student;

class CourseStudentController extends Controller
{
    public function index()
    {
        $enrollments = CourseStudent::with('course', 'student')->paginate(10);
        return view('course-students.index', ['enrollments' => $enrollments]);
    }

    public function create()
    {
        $courses = Course::all();
        $students = Student::all();
        return view('course-students.create', ['courses' => $courses, 'students' => $students]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'student_id' => 'required|exists:students,id',
        ]);

        $exists = CourseStudent::where('course_id', $validated['course_id'])
            ->where('student_id', $validated['student_id'])
            ->exists();

        if ($exists) {
            return redirect()->route('course-students.index')->with('error', 'Student already enrolled in this course');
        }

        CourseStudent::create($validated);
        return redirect()->route('course-students.index')->with('success', 'Enrollment created successfully');
    }

    public function show($id)
    {
        $enrollment = CourseStudent::with('course', 'student')->findOrFail($id);
        return view('course-students.show', ['enrollment' => $enrollment]);
    }

    public function edit($id)
    {
        $enrollment = CourseStudent::findOrFail($id);
        $courses = Course::all();
        $students = Student::all();
        return view('course-students.edit', ['enrollment' => $enrollment, 'courses' => $courses, 'students' => $students]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'student_id' => 'required|exists:students,id',
        ]);

        $enrollment = CourseStudent::findOrFail($id);

        $duplicateExists = CourseStudent::where('course_id', $validated['course_id'])
            ->where('student_id', $validated['student_id'])
            ->where('id', '!=', $enrollment->id)
            ->exists();

        if ($duplicateExists) {
            return redirect()->route('course-students.edit', $enrollment->id)
                ->with('error', 'That student is already enrolled in this course');
        }

        $enrollment->update($validated);
        return redirect()->route('course-students.show', $enrollment->id)->with('success', 'Enrollment updated successfully');
    }

    public function destroy($id)
    {
        $enrollment = CourseStudent::findOrFail($id);
        $enrollment->delete();
        return redirect()->route('course-students.index')->with('success', 'Enrollment deleted successfully');
    }
}
