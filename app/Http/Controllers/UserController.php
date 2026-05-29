<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    public function showLoginForm()
    {
        if (Session::has('Logged_id') && Session::has('Logged_role')) {
            $role = (string) Session::get('Logged_role');
            $user = User::find((int) Session::get('Logged_id'));

            if ($user && $user->requiresPasswordChange()) {
                return redirect()->route('password.change.form', ['user_id' => $user->id]);
            }

            if ($this->isSupportedRole($role)) {
                return redirect()->route($this->dashboardRouteByRole($role));
            }

            return $this->sessionUserAccount();
        }

        return view('login');
    }

    public function loginRequest(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $validated['username'])->first();

        if (! $user || ! Hash::check($validated['password'], (string) $user->password)) {
            return redirect()->back()->withErrors([
                'credentials' => 'The username or password you entered is incorrect. Please try again.',
            ])->withInput();
        }

        if (! $this->isSupportedRole((string) $user->role)) {
            return redirect()->back()->withErrors([
                'credentials' => 'This account does not have a valid dashboard role assigned.',
            ])->withInput();
        }

        Session::put('Logged_id', $user->id);
        Session::put('Logged_username', $user->username);
        Session::put('Logged_role', $user->role);

        if ($user->requiresPasswordChange()) {
            return redirect()->route('password.change.form', ['user_id' => $user->id]);
        }

        return redirect()->route($this->dashboardRouteByRole((string) $user->role));
    }

    public function showResetPasswordForm()
    {
        return view('resetPassword');
    }

    public function logoutRequest(Request $request)
    {
        return $this->sessionUserAccount($request);
    }

    public function sessionUserAccount(?Request $request = null)
    {
        $request ??= request();

        Session::forget('Logged_id');
        Session::forget('Logged_username');
        Session::forget('Logged_role');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->withNoStoreHeaders(redirect()->route('login'));
    }

    private function dashboardRouteByRole(string $role): string
    {
        return match ($role) {
            'admin' => 'dashboard.admin',
            'teacher' => 'dashboard.teacher',
            'student' => 'dashboard.student',
            default => 'login',
        };
    }

    private function isSupportedRole(string $role): bool
    {
        return in_array($role, ['student', 'teacher', 'admin'], true);
    }

    public function showChangePasswordForm(Request $request)
    {
        $loggedId = (int) Session::get('Logged_id', 0);
        $userId = (int) $request->input('user_id', 0);

        if (! $loggedId || ! $userId || $loggedId !== $userId) {
            return $this->withNoStoreHeaders(redirect()->route('login')->withErrors([
                'username' => 'User not found. Please log in again.',
            ]));
        }

        $user = User::find($userId);

        if (! $user) {
            return $this->withNoStoreHeaders(redirect()->route('login')->withErrors([
                'username' => 'User not found. Please log in again.',
            ]));
        }

        return $this->withNoStoreHeaders(response()->view('changePassword', ['user' => $user]));
    }

    public function changePasswordRequest(Request $request)
    {
        $loggedId = (int) Session::get('Logged_id', 0);

        if (! $loggedId) {
            return $this->withNoStoreHeaders(redirect()->route('login')->withErrors([
                'username' => 'User not found. Please log in again.',
            ]));
        }

        if (! $request->filled('current_password') && $request->filled('old_password')) {
            $request->merge(['current_password' => $request->input('old_password')]);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return $this->withNoStoreHeaders(back()->withErrors($validator)->withInput());
        }

        $validated = $validator->validated();

        $userId = (int) $validated['user_id'];

        if ($loggedId !== $userId) {
            return $this->withNoStoreHeaders(redirect()->route('login')->withErrors([
                'username' => 'User not found. Please log in again.',
            ]));
        }

        $user = User::find($userId);

        if (! $user) {
            return $this->withNoStoreHeaders(redirect()->route('login')->withErrors([
                'username' => 'User not found. Please log in again.',
            ]));
        }

        if (! Hash::check($validated['current_password'], (string) $user->password)) {
            return $this->withNoStoreHeaders(redirect()->route('password.change.form', ['user_id' => $userId])
                ->withErrors([
                    'current_password' => 'Current password is incorrect.',
                ])->withInput());
        }

        $newHash = Hash::make($validated['password']);

        $user->forceFill([
            'password' => $newHash,
        ])->save();

        $user->student()->update([
            'password' => $newHash,
        ]);

        // Mark password as changed so student is no longer forced to update it.
        if (($user->must_change_password ?? false)) {
            $user->must_change_password = false;
            $user->save();
        }

        if ($user->role === 'student') {
            return $this->withNoStoreHeaders(redirect()->route('dashboard.student')
                ->with('success', 'Your password has been updated successfully.'));
        }

        return $this->withNoStoreHeaders(redirect()->route('password.change.form', ['user_id' => $user->id])
            ->with('status', 'Your password has been updated successfully.'));
    }

    public function resetPasswordRequest(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|exists:users,username',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('username', $validated['username'])->first();

        if (! $user) {
            return back()->withErrors([
                'username' => 'User account not found.',
            ])->withInput();
        }

        $user->forceFill([
            'password' => Hash::make($validated['password']),
        ])->save();

        $user->student()->update([
            'password' => $user->password,
        ]);

        return redirect()->route('login')->with('status', 'Password has been reset. You can now log in.');
    }

    public function index()
    {
        if ($this->profilesTableExists()) {
            $users = User::with('profile')->paginate(10);
        } else {
            $users = User::paginate(10);
            $users->getCollection()->transform(function (User $user) {
                $user->setRelation('profile', null);

                return $user;
            });
        }

        return view('users.index', ['users' => $users]);
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'password' => 'required|string|min:8|confirmed',
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|string|max:255',
            'role' => 'nullable|string|in:user,student,teacher,admin',
        ];

        if (Schema::hasColumn('users', 'name')) {
            $rules['name'] = 'required|string|max:255|unique:users,name';
        } else {
            $rules['name'] = 'nullable|string|max:255';
        }

        if (Schema::hasColumn('users', 'username')) {
            $rules['username'] = 'required|string|max:255|unique:users,username';
        } elseif (Schema::hasColumn('users', 'email')) {
            $rules['username'] = 'required|string|max:255|unique:users,email';
        } else {
            $rules['username'] = 'required|string|max:255';
        }

        $validated = $request->validate($rules);

        $user = User::create($this->buildUserPayload($validated, true, true));

        if ($this->profilesTableExists()) {
            // Create profile only when profiles table exists.
            $user->profile()->create([
                'bio' => $validated['bio'] ?? '',
                'avatar' => $validated['avatar'] ?? '',
            ]);
        }

        return redirect()->route('users.show', $user->id)->with('success', 'User created successfully');
    }

    public function show($id)
    {
        if ($this->profilesTableExists()) {
            $user = User::with('profile')->findOrFail($id);
        } else {
            $user = User::findOrFail($id);
            $user->setRelation('profile', null);
        }

        return view('userProfile', ['user' => $user]);
    }

    public function edit($id)
    {
        if ($this->profilesTableExists()) {
            $user = User::with('profile')->findOrFail($id);
        } else {
            $user = User::findOrFail($id);
            $user->setRelation('profile', null);
        }

        return view('users.edit', ['user' => $user]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $rules = [
            'password' => 'nullable|string|min:8|confirmed',
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|string|max:255',
            'role' => 'nullable|string|in:user,student,teacher,admin',
        ];

        if (Schema::hasColumn('users', 'name')) {
            $rules['name'] = 'required|string|max:255|unique:users,name,' . $id;
        } else {
            $rules['name'] = 'nullable|string|max:255';
        }

        if (Schema::hasColumn('users', 'username')) {
            $rules['username'] = 'required|string|max:255|unique:users,username,' . $id;
        } elseif (Schema::hasColumn('users', 'email')) {
            $rules['username'] = 'required|string|max:255|unique:users,email,' . $id;
        } else {
            $rules['username'] = 'required|string|max:255';
        }

        $validated = $request->validate($rules);

        $payload = $this->buildUserPayload($validated, ! empty($validated['password']), false);

        $user->update($payload);

        if ($this->profilesTableExists()) {
            // Update or create profile only when profiles table exists.
            $user->profile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'bio' => $validated['bio'] ?? '',
                    'avatar' => $validated['avatar'] ?? '',
                ]
            );
        }

        return redirect()->route('users.show', $user->id)->with('success', 'User profile updated successfully');
    }

    private function makePasswordHash(string $plainPassword): string
    {
        return Hash::make($plainPassword);
    }

    private function buildUserPayload(array $validated, bool $includePassword, bool $forCreate): array
    {
        $payload = [];

        if (Schema::hasColumn('users', 'name')) {
            $payload['name'] = $validated['name'] ?? $validated['username'] ?? null;
        }

        if (Schema::hasColumn('users', 'username')) {
            $payload['username'] = $validated['username'];
        } elseif (Schema::hasColumn('users', 'email')) {
            $payload['email'] = $validated['username'];
        }

        if ($includePassword && Schema::hasColumn('users', 'password') && ! empty($validated['password'])) {
            $payload['password'] = $this->makePasswordHash($validated['password']);
        }

        if ($forCreate && Schema::hasColumn('users', 'role')) {
            $payload['role'] = $validated['role'] ?? 'user';
            // Force students to change password on first login
            if (($payload['role'] ?? '') === 'student' && Schema::hasColumn('users', 'must_change_password')) {
                $payload['must_change_password'] = true;
            }
        } elseif (Schema::hasColumn('users', 'role') && array_key_exists('role', $validated)) {
            $payload['role'] = $validated['role'];
        }

        if ($forCreate && Schema::hasColumn('users', 'is_active')) {
            $payload['is_active'] = true;
        }

        return $payload;
    }

    private function profilesTableExists(): bool
    {
        return Schema::hasTable('profiles');
    }

    private function withNoStoreHeaders(Response $response): Response
    {
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }
}
