<?php
use App\Http\Controllers\WhatsAppController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PesakitController;
use App\Http\Controllers\halamanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\JanjiTemuController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\UserController;

use App\Http\Controllers\StatusKehadiranController;
// use App\Http\Controllers\ResetController;
use Illuminate\Support\Facades\Route;
Route::get('/popup-whatsapp', function () {
    return view('popup-whatsapp');
});

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Dashboard routes (requires authentication)
Route::get('/dashboard', function () {
    return view('halaman.utama');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/logout', function() {
    Auth::logout(); // Log the user out
    return redirect('/'); // Redirect to homepage after logout
})->name('logout');

Route::post('/send-bulk-whatsapp', [WhatsAppController::class, 'sendBulkMessages']);

Route::get('/admin/search', [AdminController::class, 'search'])->name('admin.search');
// Route::get('/dashboard',[StatusKehadiranController::class,'attendance' ])->middleware(['admin:auth', 'verified'])->name('dashboard');

// Routes for user profile management (authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/feedback', [FeedbackController::class, 'store']);
// Routes for PenggunaController (User management)
Route::middleware('auth')->group(function () {
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index'); // View user profile
    Route::get('/pengguna/edit/', [PenggunaController::class, 'edit'])->name('pengguna.edit'); // Edit user field
    Route::put('/pengguna/{no_kad_pengenalan}', [PenggunaController::class, 'update'])->name('pengguna.update'); // Update user field
});

// Routes for PesakitController (Patient management)
Route::middleware('auth')->group(function () {
    Route::get('pesakit/index', [PesakitController::class, 'index'])->name('pesakit.index'); // Display list of patients
    Route::post('pesakit/store', [PesakitController::class, 'store'])->name('pesakit.store'); // Store new patient data
});
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

Route::get('/halaman/manual', [HalamanController::class, 'manual'])->name('halaman.manual');
    Route::get('halaman/aboutk', [halamanController::class, 'aboutk'])->name('halaman.aboutk');
    Route::get('halaman/', [halamanController::class, 'utama'])->name('halaman.utama');
    Route::get('halaman/doctor', [DoctorController::class, 'index'])->name('halaman.doctor');
// Routes for attendance management

Route::middleware('admin:auth')->group(function () {
    Route::get('/admin/pesakit', [KehadiranController::class, 'index'])->name('admin.pesakit'); // List of patients
    Route::post('/admin/pesakit/submit', [KehadiranController::class, 'submitPesakit'])->name('admin.submitPesakit'); // Update attendance
    Route::get('/admin/pengguna', [KehadiranController::class, 'penggunaIndex'])->name('admin.pengguna');

     // List of users
});

// Route::post('/submit-feedback', [FeedbackController::class, 'submitFeedback'])->name('submitFeedback');

// Routes for reports
Route::middleware('admin:auth')->group(function () {
});

    Route::get('/admin/attendance', [StatusKehadiranController::class,'attendance'])->name('admin.attendance');
    Route::post('/admin/store', [StatusKehadiranController::class, 'store'])->name('admin.store');
    Route::get('/admin/reports', [ReportController::class, 'index'])->name('admin.reports'); // View reports
    Route::get('/admin/reports/pdf', [ReportController::class, 'generatePDF'])->name('reports.pdf'); // Generate PDF report
    Route::get('/admin/reports/search', [ReportController::class, 'search'])->name('reports.search');
    Route::get('/admin/patient_list', [ReportController::class, 'papar'])->name('admin.patient_list');
    Route::get('/admin/patient_list/search',[JanjiTemuController::class,'search'])->name('pesakitData.search');
    Route::get('/admin/delete_user', [UserController::class, 'deleteUserPage'])->name('admin.delete_user');
   // Route untuk memadam pengguna
Route::post('/admin/delete_user', [UserController::class, 'deleteUser'])->name('delete.user');


    Route::get('admin/feedback', [FeedbackController::class, 'index'])->name('admin.feedback');

    Route::get('/admin/kehadiran', [ReportController::class,'kehadiran'])->name('admin.kehadiran');
    Route::delete('/admin/reports/delete-all', [ReportController::class, 'deleteAll'])->name('reports.deleteAll');
    Route::delete('/reports/{id}', [ReportController::class, 'destroy'])->name('reports.destroy');
    Route::get('/reports/filter', [ReportController::class, 'filterReports'])->name('reports.filter');
    Route::get('reports/clear-filter', [ReportController::class, 'index'])->name('reports.clearFilter');

// Routes for appointments
Route::middleware(['auth'])->group(function () {
    Route::get('/appointment/create', [JanjiTemuController::class, 'create'])->name('appointment.create');
    Route::post('/appointment/store', [JanjiTemuController::class, 'store'])->name('appointment.store');
});

// Route::middleware('admin:auth')->group(function () {
//     Route::post('/reset-table', [ResetController::class, 'resetTable'])->name('reset.table'); // Reset attendance table
// });

// Require authentication routes
require __DIR__.'/auth.php';

// Require admin authentication routes
require __DIR__.'/admin-auth.php';
