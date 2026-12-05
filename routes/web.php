<?php

use App\Http\Middleware\PrototypeRoleGuard;
use App\Support\PrototypeData\DataSource;
use Illuminate\Support\Facades\Route;

/*
 * UI shell routes. These render the approved views only.
 * Mutation endpoints are declared as not-implemented placeholders so Blade route()
 * references resolve without fabricating success; feature tasks replace them with
 * controllers, Form Requests and policies after the approval gates are satisfied.
 */

Route::get('/', fn () => view('public.home', [
  'title' => 'Home', 'activePath' => 'home', 'courses' => DataSource::courses(),
]))->name('home');
Route::view('/about', 'public.about', ['title' => 'About Us', 'activePath' => 'about'])->name('about');
Route::get('/courses', fn () => view('public.courses.index', [
  'title' => 'Course Catalog', 'activePath' => 'courses', 'courses' => DataSource::courses(),
]))->name('courses.index');
Route::get('/courses/{course}', fn (string $course) => view('public.courses.show', [
  'title' => 'Course Details', 'activePath' => 'courses', 'course' => DataSource::courses()[0] ?? null,
]))->name('courses.show');
Route::view('/contact', 'public.contact', ['title' => 'Contact Us', 'activePath' => 'contact'])->name('contact');

Route::view('/login', 'auth.login', ['title' => 'Student Login'])->name('student.login')->middleware(PrototypeRoleGuard::class . ':student');
Route::view('/register', 'auth.register', ['title' => 'Student Registration'])->name('register');
Route::view('/admin/login', 'auth.admin-login', ['title' => 'Administrator Access'])->name('admin.login')->middleware(PrototypeRoleGuard::class . ':admin');

Route::get('/student/dashboard', fn () => view('student.dashboard', [
  'title' => 'Dashboard', 'activePath' => 'dashboard', 'courses' => DataSource::courses(),
  'progress' => DataSource::computedValue('overall-progress'),
]))->name('student.dashboard')->middleware(PrototypeRoleGuard::class . ':student');
Route::get('/student/courses', fn () => view('student.courses', [
  'title' => 'My Courses', 'activePath' => 'my-courses', 'courses' => DataSource::courses(),
]))->name('student.courses')->middleware(PrototypeRoleGuard::class . ':student');
Route::view('/student/courses/{course}/learn', 'student.learning', ['title' => 'Course Learning', 'activePath' => 'my-courses'])->name('student.learning')->middleware(PrototypeRoleGuard::class . ':student');
Route::view('/student/profile', 'student.profile', ['title' => 'My Profile', 'activePath' => 'profile'])->name('student.profile')->middleware(PrototypeRoleGuard::class . ':student');

Route::get('/admin/dashboard', fn () => view('admin.dashboard', [
  'title' => 'Platform Overview', 'activePath' => 'overview',
  'stats' => (object) [
    'courses' => DataSource::computedValue('courses'),
    'students' => DataSource::computedValue('students'),
    'enrollments' => DataSource::computedValue('enrollments'),
    'unread' => DataSource::computedValue('unread'),
  ],
]))->name('admin.dashboard')->middleware(PrototypeRoleGuard::class . ':admin');
Route::get('/admin/courses', fn () => view('admin.courses.index', [
  'title' => 'Manage Courses', 'activePath' => 'courses', 'courses' => DataSource::courses(),
]))->name('admin.courses.index')->middleware(PrototypeRoleGuard::class . ':admin');
Route::view('/admin/courses/create', 'admin.courses.create', ['title' => 'Create New Course', 'activePath' => 'courses'])->name('admin.courses.create')->middleware(PrototypeRoleGuard::class . ':admin');
Route::view('/admin/courses/{course}/edit', 'admin.courses.edit', ['title' => 'Edit Course', 'activePath' => 'courses'])->name('admin.courses.edit')->middleware(PrototypeRoleGuard::class . ':admin');
Route::view('/admin/courses/{course}/materials', 'admin.courses.materials', ['title' => 'Learning Materials', 'activePath' => 'courses'])->name('admin.courses.materials')->middleware(PrototypeRoleGuard::class . ':admin');
Route::get('/admin/students', fn () => view('admin.students.index', [
  'title' => 'Manage Students', 'activePath' => 'students', 'students' => DataSource::students(),
]))->name('admin.students.index')->middleware(PrototypeRoleGuard::class . ':admin');
Route::view('/admin/students/{student}/edit', 'admin.students.edit', ['title' => 'Edit Student', 'activePath' => 'students'])->name('admin.students.edit')->middleware(PrototypeRoleGuard::class . ':admin');
Route::view('/admin/enrollments', 'admin.enrollments.index', ['title' => 'Enrollment Monitoring', 'activePath' => 'enrollments'])->name('admin.enrollments.index')->middleware(PrototypeRoleGuard::class . ':admin');
Route::get('/admin/messages', fn () => view('admin.messages.index', [
  'title' => 'Contact Messages', 'activePath' => 'messages', 'messages' => DataSource::messages(),
]))->name('admin.messages.index')->middleware(PrototypeRoleGuard::class . ':admin');

$notImplemented = fn () => abort(501, 'This operation is not implemented yet.');

Route::post('/register', $notImplemented)->name('register.store');
Route::post('/login', $notImplemented)->name('student.login.store')->middleware(PrototypeRoleGuard::class . ':student');
Route::post('/admin/login', $notImplemented)->name('admin.login.store')->middleware(PrototypeRoleGuard::class . ':admin');
Route::post('/logout', $notImplemented)->name('logout');
Route::post('/contact', $notImplemented)->name('contact.store');
Route::post('/student/courses/{course}/enroll', $notImplemented)->name('student.enroll')->middleware(PrototypeRoleGuard::class . ':student');
Route::post('/student/courses/{course}/unenroll', $notImplemented)->name('student.unenroll')->middleware(PrototypeRoleGuard::class . ':student');
Route::post('/student/materials/{material}/complete', $notImplemented)->name('student.complete')->middleware(PrototypeRoleGuard::class . ':student');
Route::patch('/student/profile', $notImplemented)->name('student.profile.update')->middleware(PrototypeRoleGuard::class . ':student');
Route::post('/admin/courses', $notImplemented)->name('admin.courses.store')->middleware(PrototypeRoleGuard::class . ':admin');
Route::patch('/admin/courses/{course}', $notImplemented)->name('admin.courses.update')->middleware(PrototypeRoleGuard::class . ':admin');
Route::delete('/admin/courses/{course}', $notImplemented)->name('admin.courses.destroy')->middleware(PrototypeRoleGuard::class . ':admin');
Route::post('/admin/courses/{course}/materials', $notImplemented)->name('admin.materials.store')->middleware(PrototypeRoleGuard::class . ':admin');
Route::patch('/admin/students/{student}', $notImplemented)->name('admin.students.update')->middleware(PrototypeRoleGuard::class . ':admin');
Route::patch('/admin/students/{student}/deactivate', $notImplemented)->name('admin.students.deactivate')->middleware(PrototypeRoleGuard::class . ':admin');
Route::patch('/admin/messages/{message}/read', $notImplemented)->name('admin.messages.read')->middleware(PrototypeRoleGuard::class . ':admin');
