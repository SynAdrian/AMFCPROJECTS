<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEnrollmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_enroll_student_in_multiple_courses_and_duplicates_are_prevented(): void
    {
        // create admin user (not used for auth middleware here, we use session values)
        $admin = User::create([
            'name' => 'Admin User',
            'username' => 'admin_user',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
            'must_change_password' => false,
        ]);

        // create a student and courses
        $student = Student::create([
            'username' => 'juan123',
            'password' => bcrypt('secret'),
            'fname' => 'Juan',
            'mname' => 'D',
            'lname' => 'Dela Cruz',
            'email' => 'juan@example.test',
            'contact_number' => '09171234567',
        ]);

        $course1 = Course::create(['code' => 'ELEC1', 'name' => 'Elective 1']);
        $course2 = Course::create(['code' => 'ELEC2', 'name' => 'Elective 2']);

        $payload = [
            'student_id' => $student->id,
            'courses' => [$course1->id, $course2->id],
        ];

        // perform request as admin by setting session values
        $response = $this->withSession([
            'Logged_id' => $admin->id,
            'Logged_username' => $admin->username,
            'Logged_role' => 'admin',
        ])->post(route('admin.enrollments.store'), $payload);

        $response->assertRedirect(route('admin.enrollments.index'));

        $this->assertDatabaseHas('course_student', [
            'student_id' => $student->id,
            'course_id' => $course1->id,
        ]);

        $this->assertDatabaseHas('course_student', [
            'student_id' => $student->id,
            'course_id' => $course2->id,
        ]);

        // Posting same payload again should not create duplicates
        $this->withSession([
            'Logged_id' => $admin->id,
            'Logged_username' => $admin->username,
            'Logged_role' => 'admin',
        ])->post(route('admin.enrollments.store'), $payload);

        $count = 
            \DB::table('course_student')
                ->where('student_id', $student->id)
                ->whereIn('course_id', [$course1->id, $course2->id])
                ->count();

        $this->assertEquals(2, $count, 'There should be exactly 2 enrollments for the student (no duplicates).');
    }
}
