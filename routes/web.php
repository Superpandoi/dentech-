<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\AdminPatientController;
use App\Http\Controllers\PaymentController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/home', [HomeController::class, 'index']);
Route::get('/members', [HomeController::class, 'members']);
Route::post('/reviews', [HomeController::class, 'submitReview']);
Route::get('/patient/dashboard', [PatientController::class, 'dashboard']);
Route::get('/patient/profile', [ProfileController::class, 'edit']);
Route::post('/patient/profile', [ProfileController::class, 'update']);

Route::get('/treatments', [AppointmentController::class, 'treatments']);
Route::get('/appointments/unavailable-slots', [AppointmentController::class, 'unavailableSlots']);
Route::post('/treatments/book', [AppointmentController::class, 'book']);
Route::get('/appointments', [AppointmentController::class, 'myAppointments']);
Route::get('/appointments/payments', [AppointmentController::class, 'paymentOverview']);
Route::get('/appointments/track', [AppointmentController::class, 'track']);
Route::get('/appointments/ticket/{referenceCode}', [AppointmentController::class, 'ticketPdf']);
Route::get('/appointments/{id}/calendar', [AppointmentController::class, 'downloadCalendarEvent']);
Route::get('/appointments/{id}', [AppointmentController::class, 'show']);
Route::post('/appointments/{id}/cancel', [AppointmentController::class, 'cancelAppointment']);

Route::get('/auth/register', [AuthController::class, 'showRegister']);
Route::post('/auth/register', [AuthController::class, 'register']);
Route::get('/auth/login', [AuthController::class, 'showLogin']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/guest-login', [AuthController::class, 'guestLogin']);
Route::post('/auth/logout', [AuthController::class, 'logout']);

Route::get('/admin/login', [AdminController::class, 'showLogin']);
Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/admin/logout', [AdminController::class, 'logout']);
Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
Route::get('/admin/appointments/export', [AdminController::class, 'exportAppointmentsCsv']);
Route::get('/admin/appointments/{id}', [AdminController::class, 'showAppointment']);
Route::post('/admin/appointments/{id}/confirm', [AdminController::class, 'confirm']);
Route::post('/admin/appointments/{id}/cancel', [AdminController::class, 'cancel']);
Route::post('/admin/appointments/{id}/reschedule', [AdminController::class, 'reschedule']);
Route::delete('/admin/appointments/{id}', [AdminController::class, 'destroy']);
Route::get('/admin/reviews', [AdminController::class, 'reviews']);
Route::put('/admin/reviews/{id}/visibility', [AdminController::class, 'toggleReviewVisibility']);
Route::delete('/admin/reviews/{id}', [AdminController::class, 'destroyReview']);
Route::get('/admin/treatments', [TreatmentController::class, 'index']);
Route::get('/admin/treatments/create', [TreatmentController::class, 'create']);
Route::post('/admin/treatments', [TreatmentController::class, 'store']);
Route::get('/admin/treatments/{id}/edit', [TreatmentController::class, 'edit']);
Route::put('/admin/treatments/{id}', [TreatmentController::class, 'update']);
Route::delete('/admin/treatments/{id}', [TreatmentController::class, 'destroy']);
Route::get('/admin/patients', [AdminPatientController::class, 'index']);
Route::get('/admin/patients/{id}', [AdminPatientController::class, 'show']);
Route::delete('/admin/patients/{id}', [AdminPatientController::class, 'destroy']);

// Payment Routes
Route::get('/payments/{appointment}', [PaymentController::class, 'show']);
Route::post('/payments/{appointment}', [PaymentController::class, 'store']);
Route::get('/payments/{payment}/cod-confirmation', [PaymentController::class, 'codConfirmation']);
Route::get('/payments/callback/{payment}', [PaymentController::class, 'paymongoCallback']);
Route::post('/payments/{payment}/confirm-cod', [PaymentController::class, 'confirmCod']);

