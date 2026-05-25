<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(): View
    {
        if (! $this->teachersTableExists()) {
            abort(503, 'Teachers table has not been migrated yet. Run php artisan migrate.');
        }

        $teachers = Teacher::paginate(5);

        return view('teachers.index', [
            'teachers' => $teachers,
        ]);
    }

    public function create(): View
    {
        if (! $this->teachersTableExists()) {
            abort(503, 'Teachers table has not been migrated yet. Run php artisan migrate.');
        }

        return view('teachers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (! $this->teachersTableExists()) {
            return redirect()->route('dashboard.admin')->withErrors([
                'teachers' => 'Teachers table has not been migrated yet. Run php artisan migrate.',
            ]);
        }

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('teachers', 'username'), Rule::unique('users', 'username')],
            'password' => 'required|string|min:8|confirmed',
            'fname' => 'nullable|string|max:255',
            'mname' => 'nullable|string|max:255',
            'lname' => 'nullable|string|max:255',
            'contact_number' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:teachers,email',
            'description' => 'nullable|string',
        ]);

        if (User::where('name', $validated['username'])->exists()) {
            return back()
                ->withErrors(['username' => 'Username already exists as a users.name key.'])
                ->withInput();
        }

        DB::transaction(function () use (&$validated): void {
            $hashedPassword = Hash::make($validated['password']);

            $user = User::create([
                'name' => $validated['username'],
                'username' => $validated['username'],
                'password' => $hashedPassword,
                'role' => 'teacher',
                'is_active' => true,
            ]);

            Profile::create([
                'user_id' => $user->id,
                'bio' => '',
                'avatar' => '',
            ]);

            $validated['password'] = $hashedPassword;
            $validated['user_id'] = $user->id;

            Teacher::create($validated);
        });

        return redirect()->route('teachers.index')->with('message', 'Teacher added successfully.');
    }

    public function show(string $id): View
    {
        if (! $this->teachersTableExists()) {
            abort(503, 'Teachers table has not been migrated yet. Run php artisan migrate.');
        }

        $teacher = Teacher::findOrFail($id);

        return view('teachers.show', [
            'teacher' => $teacher,
        ]);
    }

    public function edit(string $id): View
    {
        if (! $this->teachersTableExists()) {
            abort(503, 'Teachers table has not been migrated yet. Run php artisan migrate.');
        }

        $teacher = Teacher::findOrFail($id);

        return view('teachers.edit', [
            'teacher' => $teacher,
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        if (! $this->teachersTableExists()) {
            return redirect()->route('dashboard.admin')->withErrors([
                'teachers' => 'Teachers table has not been migrated yet. Run php artisan migrate.',
            ]);
        }

        $teacher = Teacher::findOrFail($id);
        $userId = $teacher->user_id;

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('teachers', 'username')->ignore($teacher->id),
                Rule::unique('users', 'username')->ignore($userId),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'fname' => 'nullable|string|max:255',
            'mname' => 'nullable|string|max:255',
            'lname' => 'nullable|string|max:255',
            'contact_number' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:teachers,email,' . $teacher->id,
            'description' => 'nullable|string',
        ]);

        $nameKeyQuery = User::where('name', $validated['username']);
        if ($userId) {
            $nameKeyQuery->where('id', '!=', $userId);
        }

        if ($nameKeyQuery->exists()) {
            return back()
                ->withErrors(['username' => 'Username already exists as a users.name key.'])
                ->withInput();
        }

        if (! $userId && empty($validated['password'])) {
            return back()
                ->withErrors(['password' => 'Password is required when creating a linked user account.'])
                ->withInput();
        }

        DB::transaction(function () use ($userId, &$validated, $teacher): void {
            $teacherPasswordHash = null;
            if (! empty($validated['password'])) {
                $teacherPasswordHash = Hash::make($validated['password']);
            }

            $userData = [
                'name' => $validated['username'],
                'username' => $validated['username'],
                'role' => 'teacher',
                'is_active' => true,
            ];

            if ($teacherPasswordHash !== null) {
                $userData['password'] = $teacherPasswordHash;
            }

            if ($userId) {
                User::where('id', $userId)->update($userData);
            } else {
                $user = User::create($userData + [
                    'password' => $teacherPasswordHash,
                ]);
                $validated['user_id'] = $user->id;

                Profile::create([
                    'user_id' => $user->id,
                    'bio' => '',
                    'avatar' => '',
                ]);
            }

            if ($teacherPasswordHash !== null) {
                $validated['password'] = $teacherPasswordHash;
            } else {
                unset($validated['password']);
            }

            $teacher->update($validated);
        });

        return redirect()->route('teachers.show', $teacher->id)->with('message', 'Teacher updated successfully.');
    }

    public function destroy(string $id): RedirectResponse
    {
        if (! $this->teachersTableExists()) {
            return redirect()->route('dashboard.admin')->withErrors([
                'teachers' => 'Teachers table has not been migrated yet. Run php artisan migrate.',
            ]);
        }

        $teacher = Teacher::findOrFail($id);

        DB::transaction(function () use ($teacher): void {
            $linkedUser = $teacher->user_id ? User::find($teacher->user_id) : null;

            $teacher->delete();

            if ($linkedUser && $linkedUser->role === 'teacher') {
                $linkedUser->delete();
            }
        });

        return redirect()->route('teachers.index')->with('message', 'Teacher deleted successfully.');
    }

    private function teachersTableExists(): bool
    {
        return Schema::hasTable('teachers');
    }
}
