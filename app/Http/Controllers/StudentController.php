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
use Throwable;
use Log;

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

    public function index()
    {
        $students = $this->paginateStudents();

        if (request()->ajax()) {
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

        $validated = $validator->validated();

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

            $userData = [
                'username' => $validated['username'],
                'password' => $hashedPassword,
                'role' => 'student',
                'is_active' => true,
            ];

            if (Schema::hasColumn('users', 'must_change_password')) {
                $userData['must_change_password'] = true;
            }

            $user = User::create($userData);

            Profile::create([
                'user_id' => $user->id,
                'bio' => '',
                'avatar' => '',
            ]);

            $validated['password'] = $hashedPassword;
            $validated['user_id'] = $user->id;

            Student::create($validated);
        });

        if ($request->ajax()) {
            return $this->studentListJsonResponse('Student added successfully.');
        }

        return redirect()->route('students.index')->with('message', 'Student added successfully.');
    }

    
    public function show(string $id)
    {
        $student = Student::with('degree')->findOrFail($id);

        if (request()->ajax()) {
            return view('students.partials._detail', compact('student'));
        }

        return view('studentDetails')->with ('student', $student);
    }

    
    public function edit(string $id)
    {
            $student = Student::findOrFail($id);
            $degrees = $this->degreesForForm();

            if (request()->ajax()) {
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

        $validated = $validator->validated();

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

        if (! $userId && empty($validated['password'])) {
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

            $userData = [
                'username' => $validated['username'],
                'role' => 'student',
                'is_active' => true,
            ];

            if ($studentPasswordHash !== null) {
                $userData['password'] = $studentPasswordHash;
            }

            if ($userId) {
                User::where('id', $userId)->update($userData);
            } else {
                $createData = $userData + [
                    'password' => $studentPasswordHash,
                ];

                if (Schema::hasColumn('users', 'must_change_password')) {
                    $createData['must_change_password'] = true;
                }

                $user = User::create($createData);

                if (Schema::hasColumn('users', 'must_change_password') && isset($user->id)) {
                    $user->must_change_password = true;
                    $user->save();
                }
                $validated['user_id'] = $user->id;

                Profile::create([
                    'user_id' => $user->id,
                    'bio' => '',
                    'avatar' => '',
                ]);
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

        if ($request->ajax()) {
            return $this->studentListJsonResponse('Student updated successfully.');
        }

        return redirect()->route('students.show', $student->id)->with('message', 'Student updated successfully.');
    }

    
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);

        DB::transaction(function () use ($student): void {
            $linkedUser = $student->user_id ? User::find($student->user_id) : null;

            $student->delete();

            if ($linkedUser && $linkedUser->role === 'student') {
                $linkedUser->delete();
            }
        });

        if (request()->ajax()) {
            return $this->studentListJsonResponse('Student deleted successfully.');
        }

        return redirect()->route('students.index')->with('message', 'Student deleted successfully.');
        // return 'Deleting student with ID: '.$id;
    }

    private function paginateStudents()
    {
        return Student::with('degree')->paginate(5);
    }

    private function degreesForForm()
    {
        try {
            if (! Schema::hasTable('degrees')) {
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
            'degree_id' => 'nullable|exists:degrees,id',
        ];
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
