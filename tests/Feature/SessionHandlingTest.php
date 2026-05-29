<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SessionHandlingTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_clears_each_role_session_and_blocks_back_navigation_to_dashboards(): void
    {
        foreach (['admin', 'teacher', 'student'] as $role) {
            $user = User::create([
                'name' => ucfirst($role) . ' User',
                'username' => $role . '_user',
                'password' => Hash::make('Password123!'),
                'role' => $role,
                'is_active' => true,
                'must_change_password' => false,
            ]);

            $this->post('/login', [
                'username' => $user->username,
                'password' => 'Password123!',
            ])->assertRedirect(route("dashboard.$role"));

            $this->get(route("dashboard.$role"))
                ->assertOk()
                ->assertHeader('Pragma', 'no-cache')
                ->assertHeader('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

            $this->assertStringContainsString(
                'no-store',
                $this->get(route("dashboard.$role"))->headers->get('Cache-Control')
            );

            $logout = $this->post('/logout')
                ->assertRedirect(route('login'))
                ->assertSessionMissing('Logged_id')
                ->assertSessionMissing('Logged_username')
                ->assertSessionMissing('Logged_role')
                ->assertHeader('Pragma', 'no-cache')
                ->assertHeader('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

            $this->assertStringContainsString('no-store', $logout->headers->get('Cache-Control'));

            $blockedDashboard = $this->get(route("dashboard.$role"))
                ->assertRedirect(route('login'))
                ->assertHeader('Pragma', 'no-cache')
                ->assertHeader('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

            $this->assertStringContainsString('no-store', $blockedDashboard->headers->get('Cache-Control'));
        }
    }

    public function test_change_password_page_requires_the_logged_in_user_session(): void
    {
        $user = User::create([
            'name' => 'Student User',
            'username' => 'student_user',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'is_active' => true,
            'must_change_password' => true,
        ]);

        $guestChangePassword = $this->get(route('password.change.form', ['user_id' => $user->id]))
            ->assertRedirect(route('login'))
            ->assertHeader('Pragma', 'no-cache')
            ->assertHeader('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        $this->assertStringContainsString('no-store', $guestChangePassword->headers->get('Cache-Control'));

        $loggedInChangePassword = $this->withSession([
            'Logged_id' => $user->id,
            'Logged_username' => $user->username,
            'Logged_role' => $user->role,
        ])->get(route('password.change.form', ['user_id' => $user->id]))
            ->assertOk()
            ->assertHeader('Pragma', 'no-cache')
            ->assertHeader('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        $this->assertStringContainsString('no-store', $loggedInChangePassword->headers->get('Cache-Control'));
    }

    public function test_change_password_request_must_match_the_logged_in_user_session(): void
    {
        $loggedInUser = User::create([
            'name' => 'Logged Student',
            'username' => 'logged_student',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'is_active' => true,
            'must_change_password' => true,
        ]);

        $otherUser = User::create([
            'name' => 'Other Student',
            'username' => 'other_student',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'is_active' => true,
            'must_change_password' => true,
        ]);

        $mismatchedForm = $this->withSession([
            'Logged_id' => $loggedInUser->id,
            'Logged_username' => $loggedInUser->username,
            'Logged_role' => $loggedInUser->role,
        ])->get(route('password.change.form', ['user_id' => $otherUser->id]))
            ->assertRedirect(route('login'))
            ->assertHeader('Pragma', 'no-cache')
            ->assertHeader('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        $this->assertStringContainsString('no-store', $mismatchedForm->headers->get('Cache-Control'));

        $mismatchedSubmit = $this->withSession([
            'Logged_id' => $loggedInUser->id,
            'Logged_username' => $loggedInUser->username,
            'Logged_role' => $loggedInUser->role,
        ])->post(route('password.change.request'), [
            'user_id' => $otherUser->id,
            'current_password' => 'Password123!',
            'password' => 'Password456!',
            'password_confirmation' => 'Password456!',
        ])->assertRedirect(route('login'))
            ->assertHeader('Pragma', 'no-cache')
            ->assertHeader('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        $this->assertStringContainsString('no-store', $mismatchedSubmit->headers->get('Cache-Control'));
        $this->assertTrue(Hash::check('Password123!', $otherUser->fresh()->password));
    }
}
