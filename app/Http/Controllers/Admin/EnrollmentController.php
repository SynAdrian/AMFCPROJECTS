<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;
use App\Models\CourseStudent;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = CourseStudent::with(['student', 'course'])->latest()->paginate(25);

        return view('admin.enrollments.index', compact('enrollments'));
    }

    public function create()
    {
        $students = Student::orderBy('lname')->get();
        $courses = Course::orderBy('code')->get();

        return view('admin.enrollments.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'courses' => 'required|array|min:1',
            'courses.*' => 'required|exists:courses,id',
        ]);

        $student = Student::findOrFail($data['student_id']);
        $courseIds = array_values($data['courses']);

        DB::transaction(function () use ($student, $courseIds) {
            $already = $student->courses()->pluck('courses.id')->toArray();
            $toAttach = array_diff($courseIds, $already);
            if (!empty($toAttach)) {
                $student->courses()->attach($toAttach);
            }
        });

        return redirect()->route('admin.enrollments.index')->with('success', 'Enrollment(s) saved.');
    }

    public function destroy($id)
    {
        $enrollment = CourseStudent::findOrFail($id);
        $enrollment->delete();

        return back()->with('success', 'Enrollment removed.');
    }
}
