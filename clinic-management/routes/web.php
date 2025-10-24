<?php
// routes/web.php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScheduleController;
use App\Models\Patient;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('patients', PatientController::class);
Route::resource('doctors', DoctorController::class);
Route::resource('appointments', AppointmentController::class);
Route::resource('medical-records', MedicalRecordController::class);
Route::get('/medical-records/{medicalRecord}/print-prescription', [MedicalRecordController::class, 'printPrescription'])->name('medical-records.print-prescription');
Route::resource('payments', PaymentController::class);
Route::post('/payments/{payment}/process', [PaymentController::class, 'processPayment'])->name('payments.process');

// Laporan Rumah Sakit
Route::get('/reports/hospital', [DashboardController::class, 'report'])->name('reports.hospital');

// Routes untuk jadwal dokter
Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
Route::get('/schedules/{doctor}', [ScheduleController::class, 'show'])->name('schedules.show');
Route::get('/schedules/{doctor}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
Route::put('/schedules/{doctor}', [ScheduleController::class, 'update'])->name('schedules.update');


// Routes tambahan untuk fitur khusus
Route::get('/appointments/queue/{doctor}', [AppointmentController::class, 'queue'])->name('appointments.queue');
Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.update-status');


// routes/api.php atau tambahkan ke routes/web.php
Route::get('/api/patients/search', function(Request $request) {
    $query = $request->get('q');
    $patients = Patient::where('nama', 'LIKE', "%{$query}%")
                      ->orWhere('no_rekam_medis', 'LIKE', "%{$query}%")
                      ->limit(10)
                      ->get(['id', 'nama', 'no_rekam_medis']);
    
    return response()->json($patients);
});