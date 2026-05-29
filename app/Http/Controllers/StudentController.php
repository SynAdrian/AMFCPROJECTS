<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Degree;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Illuminate\Support\Facades\Log;
use Throwable;

class StudentController extends Controller
{   
    
    public function displayStudentHomepage() {
        return view('studentHomepage', [
            'students' => $this->getStudents(),
        ]);
    }

    public function displayPasswordUpdatedLanding(Request $request)
    {
        $userId = (int) $request->query('user_id', 0);

        if (! $userId) {
            return redirect()->route('login')->withErrors([
                'username' => 'User id missing. Please log in again.',
            ]);
        }

        $user = User::find($userId);
        $student = Student::with('degree')->where('user_id', $userId)->first();

        if (! $user || ! $student) {
            return redirect()->route('login')->withErrors([
                'username' => 'Student account details are unavailable. Please log in again.',
            ]);
        }

        return view('studentPasswordUpdatedLanding', [
            'user' => $user,
            'student' => $student,
        ]);
    }

    public function displayStudentPage() {
        return view('studentPage', [
            'students' => $this->getStudents(),
        ]);
    }
    public function displayStudentPageAboutUs() {
        return view('studentAboutPage', [
            'students' => $this->getStudents(),
        ]);
    }
    
    public function displayStudentsList() {
        return view('studentPage', [
            'students' => $this->getStudents(),
        ]);
    }

    private function getStudents(): array
    {
        return [
            ['name' => 'Mark Adrian Cabic', 'age' => 19, 'course' => 'Computer Science', 'contact_number' => '123-456-7890', 'email' => 'mark.cabic@example.com', 'description' => 'A dedicated student'],
            ['name' => 'Adrian Mark Cabic', 'age' => 20, 'course' => 'Information Technology', 'contact_number' => '098-765-4321', 'email' => 'adrian.cabic@example.com', 'description' => 'An enthusiastic learner'],
            ['name' => 'Adrian Cabic Cabic', 'age' => 21, 'course' => 'Software Engineering', 'contact_number' => '555-555-5555', 'email' => 'adrian.mark.cabic@example.com', 'description' => 'A passionate individual'],
            ['name' => 'Mark Cabic Cabic', 'age' => 22, 'course' => 'Data Science', 'contact_number' => '111-111-1111', 'email' => 'mark.adrian.cabic@example.com', 'description' => 'A hardworking student'],
            ['name' => 'Mark Mark Cabic', 'age' => 19, 'course' => 'Cybersecurity', 'contact_number' => '222-222-2222', 'email' => 'mark.mark.cabic@example.com', 'description' => 'A diligent learner']
        ];
    }

    public function index(Request $request)
    {
        $students = $this->paginateStudents();

        if ($this->isAsyncCrudRequest($request)) {
            return $this->renderStudentList($students);
        }

        return view('student')->with('students', $students);
    }

    public function create(Request $request)
    {
        $degrees = $this->degreesForForm();

        if ($request->ajax()) {
            return view('students.partials._form', compact('degrees'));
        }

        return view('addstudent', compact('degrees'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->studentRules());

        if ($validator->fails()) {
            return $this->studentValidationFailureResponse($request, $validator, $this->degreesForForm());
        }

        $validated = $this->normalizeStudentPayload($validator->validated());

        if (User::where('username', $validated['username'])->exists()) {
            return $this->studentCustomErrorResponse(
                $request,
                ['username' => 'Username already exists as a users.username key.'],
                $this->degreesForForm()
            );
        }

        $msg = "Student is Added";
        Log::info($msg);

        DB::transaction(function () use (&$validated): void {
            $hashedPassword = $this->makePasswordHash($validated['password']);

            $user = User::create($this->studentUserPayload($validated, $hashedPassword, true));
            $this->ensureProfileFor($user);

            $validated['password'] = $hashedPassword;
            $validated['user_id'] = $user->id;

            Student::create($validated);
        });

        if ($this->isAsyncCrudRequest($request)) {
            return $this->studentListJsonResponse('Student added successfully.');
        }

        return redirect()->route('students.index')->with('message', 'Student added successfully.');
    }

    
    public function show(Request $request, string $id)
    {
        $student = Student::with('degree')->findOrFail($id);

        if ($this->isAsyncCrudRequest($request)) {
            return view('students.partials._detail', compact('student'));
        }

        return view('studentDetails')->with ('student', $student);
    }

    
    public function edit(Request $request, string $id)
    {
            $student = Student::findOrFail($id);
            $degrees = $this->degreesForForm();

            if ($this->isAsyncCrudRequest($request)) {
                return view('students.partials._form', compact('student', 'degrees'));
            }

            return view('editstudent', compact('student', 'degrees'));
        // return 'Showing form to edit student with ID: '.$id;
    }

    
    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);
        $userId = $student->user_id;

        $validator = Validator::make($request->all(), $this->studentRules($student, $userId));

        if ($validator->fails()) {
            return $this->studentValidationFailureResponse($request, $validator, $this->degreesForForm(), $student);
        }

        $validated = $this->normalizeStudentPayload($validator->validated());

        $nameKeyQuery = User::where('username', $validated['username']);
        if ($userId) {
            $nameKeyQuery->where('id', '!=', $userId);
        }

        if ($nameKeyQuery->exists()) {
            return $this->studentCustomErrorResponse(
                $request,
                ['username' => 'Username already exists as a users.username key.'],
                $this->degreesForForm(),
                $student
            );
        }

        $hasLinkedUser = $userId && User::whereKey($userId)->exists();

        if (! $hasLinkedUser && empty($validated['password'])) {
            return $this->studentCustomErrorResponse(
                $request,
                ['password' => 'Password is required when creating a linked user account.'],
                $this->degreesForForm(),
                $student
            );
        }

        DB::transaction(function () use ($userId, &$validated, $student): void {
            $studentPasswordHash = null;
            if (! empty($validated['password'])) {
                $studentPasswordHash = $this->makePasswordHash($validated['password']);
            }

            $userData = $this->studentUserPayload($validated, $studentPasswordHash, false);
            $linkedUser = $userId ? User::find($userId) : null;

            if ($linkedUser) {
                $linkedUser->update($userData);
                $this->ensureProfileFor($linkedUser);
            } else {
                $user = User::create($this->studentUserPayload($validated, $studentPasswordHash, true));
                $validated['user_id'] = $user->id;
                $this->ensureProfileFor($user);
            }

            if ($studentPasswordHash !== null) {
                $validated['password'] = $studentPasswordHash;
            } else {
                unset($validated['password']);
            }

            $student->update($validated);
        });

        $msg = "Student is Updated";
        Log::info($msg);

        if ($this->isAsyncCrudRequest($request)) {
            return $this->studentListJsonResponse('Student updated successfully.');
        }

        return redirect()->route('students.show', $student->id)->with('message', 'Student updated successfully.');
    }

    
    public function destroy(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        DB::transaction(function () use ($student): void {
            $linkedUser = $student->user_id ? User::find($student->user_id) : null;

            $student->delete();

            if ($linkedUser && $linkedUser->role === 'student') {
                $linkedUser->delete();
            }
        });

        if ($this->isAsyncCrudRequest($request)) {
            return $this->studentListJsonResponse('Student deleted successfully.');
        }

        return redirect()->route('students.index')->with('message', 'Student deleted successfully.');
        // return 'Deleting student with ID: '.$id;
    }

    private function paginateStudents()
    {
        return Student::with('degree')->latest('id')->paginate(5);
    }

    private function degreesForForm()
    {
        try {
            if (! $this->degreesTableAvailable()) {
                return collect();
            }

            return Degree::orderBy('name')->get();
        } catch (Throwable $exception) {
            Log::warning('Unable to load degrees for student form.', [
                'error' => $exception->getMessage(),
            ]);

            return collect();
        }
    }

    private function studentRules(?Student $student = null, ?int $userId = null): array
    {
        $studentId = $student?->id;

        return [
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('students', 'username')->ignore($studentId),
                Rule::unique('users', 'username')->ignore($userId),
            ],
            'password' => [$student ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'fname' => 'nullable|string|max:255',
            'mname' => 'nullable|string|max:255',
            'lname' => 'nullable|string|max:255',
            'contact_number' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('students', 'email')->ignore($studentId)],
            'description' => 'nullable|string',
            'degree_id' => $this->degreeIdRules(),
        ];
    }

    private function degreeIdRules(): array
    {
        return ['nullable'];
    }

    private function degreesTableAvailable(): bool
    {
        try {
            return Schema::hasTable('degrees');
        } catch (Throwable $exception) {
            Log::warning('Unable to inspect degrees table.', [
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    private function normalizeStudentPayload(array $validated): array
    {
        $validated['degree_id'] = $this->resolveDegreeId($validated['degree_id'] ?? null);

        return $validated;
    }

    private function resolveDegreeId($degreeId): ?int
    {
        if (blank($degreeId) || ! is_numeric($degreeId)) {
            return null;
        }

        $degreeId = (int) $degreeId;

        if ($degreeId < 1 || ! $this->degreesTableAvailable()) {
            return null;
        }

        try {
            return Degree::whereKey($degreeId)->exists() ? $degreeId : null;
        } catch (Throwable $exception) {
            Log::warning('Unable to validate degree assignment for student form.', [
                'degree_id' => $degreeId,
                'error' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    private function studentUserPayload(array $validated, ?string $passwordHash, bool $isCreate): array
    {
        $payload = [];

        if ($this->usersColumnExists('name')) {
            $payload['name'] = $this->studentDisplayName($validated);
        }

        if ($this->usersColumnExists('username')) {
            $payload['username'] = $validated['username'];
        }

        if ($passwordHash !== null && $this->usersColumnExists('password')) {
            $payload['password'] = $passwordHash;
        }

        if ($this->usersColumnExists('role')) {
            $payload['role'] = 'student';
        }

        if ($this->usersColumnExists('is_active')) {
            $payload['is_active'] = true;
        }

        if ($isCreate && $this->usersColumnExists('must_change_password')) {
            $payload['must_change_password'] = true;
        }

        return $payload;
    }

    private function studentDisplayName(array $validated): string
    {
        $name = trim(implode(' ', array_filter([
            $validated['fname'] ?? null,
            $validated['mname'] ?? null,
            $validated['lname'] ?? null,
        ])));

        return $name !== '' ? $name : $validated['username'];
    }

    private function usersColumnExists(string $column): bool
    {
        try {
            return Schema::hasColumn('users', $column);
        } catch (Throwable $exception) {
            Log::warning('Unable to inspect users table column.', [
                'column' => $column,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    private function ensureProfileFor(User $user): void
    {
        try {
            if (! Schema::hasTable('profiles')) {
                return;
            }

            Profile::firstOrCreate(
                ['user_id' => $user->id],
                ['bio' => '', 'avatar' => '']
            );
        } catch (Throwable $exception) {
            Log::warning('Unable to create student profile.', [
                'user_id' => $user->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    private function isAsyncCrudRequest(Request $request): bool
    {
        return $request->ajax() || $request->expectsJson();
    }

    private function renderStudentList($students, ?string $message = null): View
    {
        return view('students.partials._list', [
            'students' => $students,
            'message' => $message,
        ]);
    }

    private function studentListJsonResponse(string $message): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'html' => $this->renderStudentList($this->paginateStudents())->render(),
            'redirect_url' => route('students.index'),
        ]);
    }

    private function studentValidationFailureResponse(
        Request $request,
        $validator,
        $degrees,
        ?Student $student = null
    ) {
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'html' => view('students.partials._form', [
                    'degrees' => $degrees,
                    'student' => $student,
                    'errors' => $this->makeViewErrorBag($validator->errors()),
                ])->render(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return back()->withErrors($validator)->withInput();
    }

    private function studentCustomErrorResponse(
        Request $request,
        array $errors,
        $degrees,
        ?Student $student = null
    ) {
        if ($request->ajax()) {
            $messageBag = new MessageBag($errors);

            return response()->json([
                'success' => false,
                'errors' => $errors,
                'html' => view('students.partials._form', [
                    'degrees' => $degrees,
                    'student' => $student,
                    'errors' => $this->makeViewErrorBag($messageBag),
                ])->render(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return back()->withErrors($errors)->withInput();
    }

    private function makePasswordHash(string $plainPassword): string
    {
        return Hash::make($plainPassword);
    }

    private function makeViewErrorBag(MessageBag $messageBag): ViewErrorBag
    {
        return (new ViewErrorBag())->put('default', $messageBag);
    }
}
