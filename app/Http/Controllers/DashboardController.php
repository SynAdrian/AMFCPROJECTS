<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function student(): View
    {
        $userId = (int) session('Logged_id', 0);
        $student = Student::with('degree')->where('user_id', $userId)->first();

        return view('dashboards.student', [
            'student' => $student,
        ]);
    }

    public function teacher(): View
    {
        $userId = (int) session('Logged_id', 0);
        $teacher = $this->teachersTableExists()
            ? Teacher::where('user_id', $userId)->first()
            : null;

        return view('dashboards.teacher', [
            'teacher' => $teacher,
        ]);
    }

    public function admin(): View
    {
        $teachersTableExists = $this->teachersTableExists();

        return view('dashboards.admin', [
            'studentCount' => Student::count(),
            'teacherCount' => $teachersTableExists ? Teacher::count() : 0,
            'userCount' => User::count(),
            'courseCount' => Course::count(),
            'latestStudents' => Student::latest('id')->take(5)->get(),
            'latestTeachers' => $teachersTableExists ? Teacher::latest('id')->take(5)->get() : collect(),
            'latestCourses' => Course::latest('id')->take(5)->get(),
            'teachersTableExists' => $teachersTableExists,
        ]);
    }

    private function teachersTableExists(): bool
    {
        return Schema::hasTable('teachers');
    }
}
