<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculateController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PSUController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DegreeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseStudentController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TeacherController;


// Maintenance routes
Route::get('/maintenance', [PageController::class, 'maintenance'])->name('maintenance');
Route::post('/maintenance', [PageController::class, 'updateMaintenanceRoutes'])
   ->middleware(['sessionUserAccount', 'role:admin'])
   ->name('maintenance.update');

Route::get('/', [UserController::class, 'showLoginForm']);

Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UserController::class, 'loginRequest'])->name('login.request');
Route::post('/logout', [UserController::class, 'logoutRequest'])->name('logout.request');
Route::get('/reset-password', [UserController::class, 'showResetPasswordForm'])->name('password.reset.form');
Route::post('/reset-password', [UserController::class, 'resetPasswordRequest'])->name('password.reset.request');

// Change password (forced or normal)
Route::get('/change-password', [UserController::class, 'showChangePasswordForm'])->name('password.change.form');
Route::post('/change-password', [UserController::class, 'changePasswordRequest'])->name('password.change.request');


Route::get('/homePage',[StudentController::class, 'displayStudentHomepage'])->name("studentHomePageRoute");
Route::get('/studentPage',[StudentController::class, 'displayStudentPage'])->name("studentPageRoute");
Route::get('/studentAboutPage',[StudentController::class, 'displayStudentPageAboutUs'])->name("studentAboutPageRoute");


Route::get('/greetings', [ClientController::class, 'displayGreetings'])->name("greetingsRoute");



Route::get('/about', [PageController::class, 'about'])->name("aboutRoute");


Route::get('/add',[CalculateController::class, 'addition'] )->name("additionRoute");
Route::get('/subtract',[CalculateController::class, 'subtract'] )->name("subtractionRoute");
Route::get('/multiply',[CalculateController::class, 'multiply'] )->name("multiplicationRoute");
Route::get('/divide',[CalculateController::class, 'divide'] )->name("divisionRoute");
Route::get('/remainder',[CalculateController::class, 'remainder'] )->name("remainderRoute");

Route::resource('/client', ClientController::class);




Route::get('/welcome', [PSUController::class, 'welcome'])->name("psuWelcomeRoute");

Route::get('/mission', [PSUController::class, 'mission'])->name("psuMissionRoute");

Route::get('/vision', [PSUController::class, 'vision'])->name("psuVisionRoute");

Route::get('/eomspolicy', [PSUController::class, 'EOMSPolicy'])->name("psuEOMSPolicyRoute");

Route::get('/student/{name}/{course}', [PSUController::class, 'student'])->name("psuStudentRoute");

Route::middleware(['sessionUserAccount'])->group(function () {
   // Role-specific dashboards
   Route::get('/dashboard/student', [DashboardController::class, 'student'])
      ->middleware(['role:student', \App\Http\Middleware\RequirePasswordChange::class])
      ->name('dashboard.student');

   Route::get('/dashboard/teacher', [DashboardController::class, 'teacher'])
      ->middleware('role:teacher')
      ->name('dashboard.teacher');

   Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
      ->middleware('role:admin')
      ->name('dashboard.admin');

   // Management routes
   Route::resource('/students', StudentController::class)->middleware('role:admin');
   Route::resource('/teachers', TeacherController::class)->middleware('role:admin');
   Route::resource('/users', UserController::class)->middleware('role:admin');
   Route::resource('/courses', CourseController::class)->middleware('role:admin');

   Route::resource('/degrees', DegreeController::class)->middleware(['role:admin,teacher']);
   Route::resource('/clients', ClientController::class);

   // Admin enrollments: allow admin to enroll students into multiple courses
   Route::prefix('admin')->middleware('role:admin')->group(function () {
      Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('admin.enrollments.index');
      Route::get('/enrollments/create', [EnrollmentController::class, 'create'])->name('admin.enrollments.create');
      Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('admin.enrollments.store');
      Route::delete('/enrollments/{id}', [EnrollmentController::class, 'destroy'])->name('admin.enrollments.destroy');
   });

   Route::middleware(['Group'])->group(function () {
      // Profile route removed per request.

      Route::get('/dashboard', function () {
         $role = (string) session('Logged_role', 'student');

         return match ($role) {
            'admin' => redirect()->route('dashboard.admin'),
            'teacher' => redirect()->route('dashboard.teacher'),
            default => redirect()->route('dashboard.student'),
         };
      })->name("dashboardRoute");

      Route::get('/aboutus', [ClientController::class, 'displayAboutUs'])->name("aboutUsRoute");
   });
});

Route::get('/demo', [PageController::class, 'demo']);

// Route::get('/greet/{name?}message{msg?}', function ($name = 'Adrian', $msg = 'Welcome Back') {
//     return 'Hello '.$name.'Pakyu ka'.$msg;
// })->name("greetRoute");

// Route::get('name', function () {
//     return 'Adrian Mark Cabic';
// })->name("getNameRoute");

// Route::get('redirect', function () {
//     return redirect()->route("getNameRoute");
// })->name("redirectRoute");

// Route::get('search/{id}', function ($id) {
//     return 'ID: SC23'.$id;
// })->name("searchRoute")->where('id', '[0-9]+');

// //Grouping Routes
// Route::prefix("admin")->group ( function() {
// Route::get('/dashboard', function () {
//    return 'Welcome to the Admin Dashboard';
// });
// Route::get('/profile', function () {
//    return 'Welcome to the Admin Profile';
// });
// Route::get('/settings', function () {
//    return 'Welcome to the Admin Settings';
// });
// });

// // Task 1: CREATING NAME ROUTES

// Route::get('/home', function () {
//     return 'I Am Adrian Mark Cabic. Welcome to the Home Page!';
// })->name("homeRoute");

// // Task 2: REDIRECTING NAME ROUTES

//  Route::get('/redirect', function () {
//     return redirect()->route("homeRoute"); 
//     })->name("redirectRoute");

// // Task 3:REQUIRED ROUTE PARAMETERS

// Route::get('/greet/{name}', function ($name) {
//     return 'Hello, '.$name;
// });

// // Task 4: OPTIONAL ROUTE PARAMETERS

// Route::get('/student/{name?}', function ($name = 'Student!') {
//     return 'Hello, '.$name;
// });

// // Task 5: ROUTE GROUP WITH PREFIX

// Route::prefix("admin")->group ( function() {
//     Route::get('/dashboard', function () {
//        return 'Dashboard Page'; 
//     })->name("dashboardRoute");

//     Route::get('/profile', function () {
//        return 'Welcome to the Profile';
//     })->name("profileRoute");

//     Route::get('/settings', function () {
//        return 'Settings Page';
//     })->name("settingsRoute");
//     });

// // Task 6: REDIRECTING TO A ROUTE GROUP

// Route::get('/redirectAdminDashboard', function () {
//     return redirect()->route("dashboardRoute");
//     })->name("adminRedirectRoute");

//


    