<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentFirstLoginPasswordChangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_student_login_redirects_to_change_password_and_next_login_goes_to_dashboard(): void
    {
        $user = User::create([
            'name' => 'Student User',
            'username' => 'student1',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'is_active' => true,
            'must_change_password' => true,
        ]);

        $firstLogin = $this->post('/login', [
            'username' => 'student1',
            'password' => 'Password123!',
        ]);

        $firstLogin->assertRedirect(route('password.change.form', ['user_id' => $user->id]));

        $changePassword = $this->post('/change-password', [
            'user_id' => $user->id,
            'current_password' => 'Password123!',
            'password' => 'Password456!',
            'password_confirmation' => 'Password456!',
        ]);

        $changePassword->assertRedirect(route('dashboard.student'));

        $user->refresh();

        $this->assertFalse($user->must_change_password);
        $this->assertTrue(Hash::check('Password456!', $user->password));

        $secondLogin = $this->post('/login', [
            'username' => 'student1',
            'password' => 'Password456!',
        ]);

        $secondLogin->assertRedirect(route('dashboard.student'));
    }
}