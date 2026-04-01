<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AppointmentController;
// ==================== TRANG CHỦ ====================
Route::get('/', function () {
    return view('home'); // đổi từ welcome -> home cho đúng layout bạn làm
})->name('home');

// ==================== BÀI 1 ====================
Route::resource('students', StudentController::class);

// ==================== BÀI 2 ====================
Route::resource('products', ProductController::class)->only([
    'index', 'create', 'store', 'edit', 'update', 'destroy'
]);

// ==================== BÀI 3 ====================
Route::resource('enrollments', EnrollmentController::class)->only([
    'index', 'create', 'store'
]);
Route::resource('courses', CourseController::class);
    
Route::resource('orders', OrderController::class)->only([
    'index','create','store','show'
]);

Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

Route::get('/orders/{id}/status', [OrderController::class, 'updateStatus'])
    ->name('orders.status');
use App\Models\Enrollment;

Route::get('/debug-enroll', function () {
    return class_exists(\App\Models\Enrollment::class) ? 'OK' : 'FAIL';
});