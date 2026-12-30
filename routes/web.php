<?php

use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\ExperienceController as AdminExperienceController;
use App\Http\Controllers\Admin\HobbyController as AdminHobbyController;
use App\Http\Controllers\Admin\MemberCategoryController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\PublicationController as AdminPublicationController;
use App\Http\Controllers\Admin\TeamPhotoController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\HobbyController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Home')->name('home');
Route::inertia('/education', 'Education')->name('education');
Route::get('/experience', [ExperienceController::class, 'index'])->name('experience');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/publications', [PublicationController::class, 'index'])->name('publications');
Route::get('/members', [MemberController::class, 'index'])->name('members');
Route::get('/publications/{publication}/pdf', [PublicationController::class, 'pdf'])->name('publications.pdf');
Route::get('/hobbies', [HobbyController::class, 'index'])->name('hobbies');
Route::inertia('/contact', 'Contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'store'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:10,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/verify-email', [EmailVerificationController::class, 'show'])->name('verification.notice');
    Route::post('/verify-email', [EmailVerificationController::class, 'verify'])->middleware('throttle:10,1')->name('verification.verify');
    Route::post('/verify-email/resend', [EmailVerificationController::class, 'resend'])->middleware('throttle:6,1')->name('verification.resend');
    Route::get('/student-corner', [StudentController::class, 'index'])->middleware('email.verified')->name('student');
    Route::get('/student-corner/profile', [ProfileController::class, 'editStudent'])->name('student.profile');
    Route::put('/student-corner/profile/details', [ProfileController::class, 'updateDetails'])->name('student.profile.details');
    Route::put('/student-corner/profile', [ProfileController::class, 'update']);
    Route::put('/student-corner/profile/password', [ProfileController::class, 'updatePassword']);
    Route::post('/student-corner/profile/photo', [ProfileController::class, 'updatePhoto'])->middleware(['email.verified', 'throttle:10,1']);
    Route::delete('/student-corner/profile/photo', [ProfileController::class, 'destroyPhoto'])->middleware('email.verified');
    Route::middleware(['email.verified', 'approved'])->group(function () {
        Route::get('/student-corner/documents/{document}', [StudentController::class, 'show'])->name('student.documents.show');
        Route::get('/student-corner/documents/{document}/download', [StudentController::class, 'download'])->name('student.documents.download');
    });
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::inertia('/', 'admin/Dashboard')->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
    Route::resource('experiences', AdminExperienceController::class)->except('show');
    Route::resource('hobbies', AdminHobbyController::class)->except('show');
    Route::resource('projects', AdminProjectController::class)->except('show');
    Route::resource('documents', AdminDocumentController::class)->except('show');
    Route::resource('publications', AdminPublicationController::class)->except('show');
    Route::resource('member-categories', MemberCategoryController::class)->except('show');
    Route::resource('team-photos', TeamPhotoController::class)->except('show');
    Route::resource('users', AdminUserController::class)->only(['index', 'edit', 'update']);
    Route::post('/users/{user}/approve', [AdminUserController::class, 'approve'])->name('users.approve');
    Route::delete('/users/{user}/approve', [AdminUserController::class, 'revoke'])->name('users.revoke');
    Route::post('/users/{user}/reject', [AdminUserController::class, 'reject'])->name('users.reject');
    Route::delete('/users/{user}/photo', [AdminUserController::class, 'destroyPhoto'])->name('users.photo.destroy');
    Route::resource('messages', ContactMessageController::class)->only(['index', 'show', 'destroy']);
    Route::post('/messages/{message}/reply', [ContactMessageController::class, 'reply'])->name('messages.reply');
});

// Keep links to the old static .html pages working
foreach ([
    '/index.html' => 'home',
    '/Education.html' => 'education',
    '/Experience.html' => 'experience',
    '/Projects.html' => 'projects',
    '/Publications.html' => 'publications',
    '/StudentCorner.html' => 'student',
    '/student' => 'student',
    '/Hobbies.html' => 'hobbies',
    '/Contact.html' => 'contact',
    '/admin/login' => 'login',
] as $oldPath => $routeName) {
    Route::get($oldPath, fn () => to_route($routeName, status: 301));
}
