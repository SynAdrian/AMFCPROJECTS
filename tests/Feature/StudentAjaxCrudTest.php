<?php

namespace Tests\Feature;

use App\Models\Degree;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentAjaxCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_load_student_crud_partials_via_ajax(): void
    {
        $admin = $this->makeAdminUser();
        $degree = Degree::create(['name' => 'Bachelor of Science in Information Technology']);
        $student = $this->makeStudent($admin, $degree, [
            'username' => 'ajax_student',
            'email' => 'ajax_student@example.com',
        ]);

        $this->adminSession($admin)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('student-list-panel', false)
            ->assertSee('ajax_student@example.com', false);

        $this->adminSession($admin)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('students.create'))
            ->assertOk()
            ->assertSee('student-form-wrapper', false)
            ->assertSee('action="' . route('students.store') . '"', false)
            ->assertDontSee('PROMO50', false)
            ->assertSee('Add Student', false);

        $this->adminSession($admin)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('students.show', $student->id))
            ->assertOk()
            ->assertSee('student-detail-shell', false)
            ->assertSee('ajax_student', false);

        $this->adminSession($admin)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('students.edit', $student->id))
            ->assertOk()
            ->assertSee('Edit Student', false)
            ->assertSee('action="' . route('students.update', $student->id) . '"', false)
            ->assertDontSee('PROMO50', false)
            ->assertSee('ajax_student', false);
    }

    public function test_admin_can_store_update_and_delete_student_via_ajax(): void
    {
        $admin = $this->makeAdminUser();
        $degree = Degree::create(['name' => 'Bachelor of Science in Computer Science']);

        $storeResponse = $this->adminSession($admin)
            ->withHeaders([
                'Accept' => 'application/json',
                'X-Requested-With' => 'XMLHttpRequest',
            ])
            ->post(route('students.store'), [
                'username' => 'ajax_store_student',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
                'fname' => 'Ajax',
                'mname' => 'Test',
                'lname' => 'Student',
                'contact_number' => '09171234567',
                'email' => 'ajax_store_student@example.com',
                'description' => 'Created through AJAX',
                'degree_id' => $degree->id,
            ]);

        $storeResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Student added successfully.')
            ->assertSee('ajax_store_student@example.com', false)
            ->assertDontSee('PROMO50', false);

        $student = Student::where('username', 'ajax_store_student')->firstOrFail();

        $this->assertDatabaseHas('users', [
            'id' => $student->user_id,
            'username' => 'ajax_store_student',
            'role' => 'student',
        ]);

        $updateResponse = $this->adminSession($admin)
            ->withHeaders([
                'Accept' => 'application/json',
                'X-Requested-With' => 'XMLHttpRequest',
            ])
            ->put(route('students.update', $student->id), [
                'username' => 'ajax_store_student_updated',
                'password' => 'Password456!',
                'password_confirmation' => 'Password456!',
                'fname' => 'Updated',
                'mname' => 'Ajax',
                'lname' => 'Student',
                'contact_number' => '09998887766',
                'email' => 'ajax_store_student_updated@example.com',
                'description' => 'Updated through AJAX',
                'degree_id' => $degree->id,
            ]);

        $updateResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Student updated successfully.')
            ->assertSee('ajax_store_student_updated@example.com', false)
            ->assertDontSee('PROMO50', false);

        $student->refresh();

        $this->assertSame('ajax_store_student_updated', $student->username);
        $this->assertSame('ajax_store_student_updated@example.com', $student->email);
        $this->assertDatabaseHas('users', [
            'id' => $student->user_id,
            'username' => 'ajax_store_student_updated',
            'role' => 'student',
        ]);

        $this->assertTrue(Hash::check('Password456!', User::findOrFail($student->user_id)->password));

        $deleteResponse = $this->adminSession($admin)
            ->withHeaders([
                'Accept' => 'application/json',
                'X-Requested-With' => 'XMLHttpRequest',
            ])
            ->delete(route('students.destroy', $student->id));

        $deleteResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Student deleted successfully.')
            ->assertDontSee('PROMO50', false);

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        $this->assertDatabaseMissing('users', ['id' => $student->user_id]);
    }

    public function test_ajax_store_returns_form_html_when_validation_fails(): void
    {
        $admin = $this->makeAdminUser();

        $response = $this->adminSession($admin)
            ->withHeaders([
                'Accept' => 'application/json',
                'X-Requested-With' => 'XMLHttpRequest',
            ])
            ->post(route('students.store'), [
                'username' => '',
                'password' => '',
                'password_confirmation' => '',
                'contact_number' => '',
                'email' => '',
            ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertSee('student-form-wrapper', false)
            ->assertDontSee('PROMO50', false);
    }

    public function test_admin_can_use_standalone_student_create_and_edit_forms(): void
    {
        $admin = $this->makeAdminUser();
        $degree = Degree::create(['name' => 'Bachelor of Science in Data Science']);

        $this->adminSession($admin)
            ->get(route('students.create'))
            ->assertOk()
            ->assertSee('action="' . route('students.store') . '"', false);

        $storeResponse = $this->adminSession($admin)
            ->post(route('students.store'), [
                'username' => 'standalone_student',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
                'fname' => 'Standalone',
                'mname' => 'Create',
                'lname' => 'Student',
                'contact_number' => '09175551234',
                'email' => 'standalone_student@example.com',
                'description' => 'Created through normal form post',
                'degree_id' => $degree->id,
            ]);

        $storeResponse->assertRedirect(route('students.index'));

        $student = Student::where('username', 'standalone_student')->firstOrFail();
        $linkedUser = User::findOrFail($student->user_id);

        $this->assertTrue(Hash::check('Password123!', $linkedUser->password));

        $this->adminSession($admin)
            ->get(route('students.edit', $student->id))
            ->assertOk()
            ->assertSee('action="' . route('students.update', $student->id) . '"', false)
            ->assertSee('name="_method" value="PUT"', false);

        $updateResponse = $this->adminSession($admin)
            ->post(route('students.update', $student->id), [
                '_method' => 'PUT',
                'username' => 'standalone_student_updated',
                'password' => '',
                'password_confirmation' => '',
                'fname' => 'Standalone',
                'mname' => 'Updated',
                'lname' => 'Student',
                'contact_number' => '09176667777',
                'email' => 'standalone_student_updated@example.com',
                'description' => 'Updated through normal form post',
                'degree_id' => $degree->id,
            ]);

        $updateResponse->assertRedirect(route('students.show', $student->id));

        $student->refresh();
        $linkedUser->refresh();

        $this->assertSame('standalone_student_updated', $student->username);
        $this->assertSame('standalone_student_updated@example.com', $student->email);
        $this->assertSame('standalone_student_updated', $linkedUser->username);
        $this->assertTrue(Hash::check('Password123!', $linkedUser->password));
    }

    public function test_admin_can_create_student_without_degree_assignment(): void
    {
        $admin = $this->makeAdminUser();

        $this->adminSession($admin)
            ->get(route('students.create'))
            ->assertOk()
            ->assertSee('-- Select a Degree Program --', false);

        $response = $this->adminSession($admin)
            ->post(route('students.store'), [
                'username' => 'student_without_degree',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
                'fname' => 'No',
                'mname' => '',
                'lname' => 'Degree',
                'contact_number' => '09170001111',
                'email' => 'student_without_degree@example.com',
                'description' => 'No degree yet',
                'degree_id' => '',
            ]);

        $response->assertRedirect(route('students.index'));

        $student = Student::where('username', 'student_without_degree')->firstOrFail();

        $this->assertNull($student->degree_id);
        $this->assertDatabaseHas('users', [
            'id' => $student->user_id,
            'name' => 'No Degree',
            'username' => 'student_without_degree',
            'role' => 'student',
        ]);
    }

    public function test_invalid_degree_assignment_does_not_block_student_create_or_update(): void
    {
        $admin = $this->makeAdminUser();
        $degree = Degree::create(['name' => 'Bachelor of Science in Optional Degree']);

        $createResponse = $this->adminSession($admin)
            ->post(route('students.store'), [
                'username' => 'student_invalid_degree',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
                'fname' => 'Invalid',
                'mname' => '',
                'lname' => 'Degree',
                'contact_number' => '09170002222',
                'email' => 'student_invalid_degree@example.com',
                'description' => 'Invalid degree should be ignored',
                'degree_id' => 999999,
            ]);

        $createResponse->assertRedirect(route('students.index'));

        $student = Student::where('username', 'student_invalid_degree')->firstOrFail();

        $this->assertNull($student->degree_id);

        $updateResponse = $this->adminSession($admin)
            ->put(route('students.update', $student->id), [
                'username' => 'student_invalid_degree_updated',
                'password' => '',
                'password_confirmation' => '',
                'fname' => 'Invalid',
                'mname' => '',
                'lname' => 'Degree Updated',
                'contact_number' => '09170003333',
                'email' => 'student_invalid_degree_updated@example.com',
                'description' => 'Still works with invalid degree',
                'degree_id' => 'not-a-degree',
            ]);

        $updateResponse->assertRedirect(route('students.show', $student->id));

        $student->refresh();

        $this->assertNull($student->degree_id);
        $this->assertSame('student_invalid_degree_updated', $student->username);

        $validUpdateResponse = $this->adminSession($admin)
            ->put(route('students.update', $student->id), [
                'username' => 'student_valid_degree_updated',
                'password' => '',
                'password_confirmation' => '',
                'fname' => 'Valid',
                'mname' => '',
                'lname' => 'Degree Updated',
                'contact_number' => '09170004444',
                'email' => 'student_valid_degree_updated@example.com',
                'description' => 'Valid degree still saves',
                'degree_id' => $degree->id,
            ]);

        $validUpdateResponse->assertRedirect(route('students.show', $student->id));

        $student->refresh();

        $this->assertSame($degree->id, $student->degree_id);
    }

    public function test_admin_can_repair_student_without_linked_user_during_update(): void
    {
        $admin = $this->makeAdminUser();
        $degree = Degree::create(['name' => 'Bachelor of Science in Information Systems']);
        $student = Student::create([
            'username' => 'orphan_student',
            'password' => Hash::make('Password123!'),
            'fname' => 'Orphan',
            'mname' => '',
            'lname' => 'Student',
            'contact_number' => '09172223333',
            'email' => 'orphan_student@example.com',
            'description' => 'Missing linked user',
            'degree_id' => $degree->id,
            'user_id' => null,
        ]);

        $response = $this->adminSession($admin)
            ->put(route('students.update', $student->id), [
                'username' => 'orphan_student_repaired',
                'password' => 'Password456!',
                'password_confirmation' => 'Password456!',
                'fname' => 'Repaired',
                'mname' => '',
                'lname' => 'Student',
                'contact_number' => '09174445555',
                'email' => 'orphan_student_repaired@example.com',
                'description' => 'Linked user recreated',
                'degree_id' => $degree->id,
            ]);

        $response->assertRedirect(route('students.show', $student->id));

        $student->refresh();
        $linkedUser = User::findOrFail($student->user_id);

        $this->assertNotNull($student->user_id);
        $this->assertSame('orphan_student_repaired', $linkedUser->username);
        $this->assertSame('student', $linkedUser->role);
        $this->assertTrue(Hash::check('Password456!', $linkedUser->password));
    }

    private function adminSession(User $admin): self
    {
        return $this->withSession([
            'Logged_id' => $admin->id,
            'Logged_username' => $admin->username,
            'Logged_role' => $admin->role,
        ]);
    }

    private function makeAdminUser(): User
    {
        return User::create([
            'name' => 'Admin User',
            'username' => 'admin_ajax',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
            'is_active' => true,
            'must_change_password' => false,
        ]);
    }

    private function makeStudent(User $admin, Degree $degree, array $overrides = []): Student
    {
        $studentUser = User::create([
            'name' => $overrides['username'] ?? 'ajax_student',
            'username' => $overrides['username'] ?? 'ajax_student',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'is_active' => true,
            'must_change_password' => false,
        ]);

        return Student::create([
            'username' => $overrides['username'] ?? 'ajax_student',
            'password' => Hash::make('Password123!'),
            'fname' => 'Ajax',
            'mname' => 'Read',
            'lname' => 'Student',
            'contact_number' => '09170000000',
            'email' => $overrides['email'] ?? 'ajax_student@example.com',
            'description' => 'Loaded through AJAX',
            'degree_id' => $degree->id,
            'user_id' => $studentUser->id,
        ]);
    }
}
