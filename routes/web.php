<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\BloodBankController as AdminBloodBankController;
use App\Http\Controllers\BloodBank\DashboardController as BloodBankDashboard;
use App\Http\Controllers\BloodBank\ProfileController as BloodBankProfileController;
use App\Http\Controllers\BloodBank\StockController;
use App\Http\Controllers\BloodBank\EventController;
use App\Http\Controllers\BloodBank\TransferController;
use App\Http\Controllers\BloodBank\AnalyticsController;
use App\Http\Controllers\BloodBank\RecordsController;
use App\Http\Controllers\BloodBank\RatingsController;
use App\Http\Controllers\User\BloodRequestController;
use App\Http\Controllers\User\DonorController;
use App\Http\Controllers\User\SearchController;
use App\Http\Controllers\User\RatingController;

Route::get('/', function () {
    return view('welcome');
});

// ─── Normal User ───────────────────────────────────────────
Route::middleware(['auth', 'verified', 'user'])->group(function () {
    Route::get('/dashboard', function () {
        $totalRequests     = \App\Models\BloodRequest::where('user_id', auth()->id())->count();
        $pendingRequests   = \App\Models\BloodRequest::where('user_id', auth()->id())->where('status', 'pending')->count();
        $fulfilledRequests = \App\Models\BloodRequest::where('user_id', auth()->id())->where('status', 'fulfilled')->count();
        $recentRequests    = \App\Models\BloodRequest::where('user_id', auth()->id())->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalRequests', 'pendingRequests', 'fulfilledRequests', 'recentRequests'
        ));
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Blood Search
    Route::get('/search', [SearchController::class, 'index'])->name('user.search');
    Route::post('/search', [SearchController::class, 'search'])->name('user.search.results');

    // Events (Donation Camps)
    Route::get('/events', [\App\Http\Controllers\User\EventController::class, 'index'])->name('user.events.index');
    Route::post('/events/{id}/register', [\App\Http\Controllers\User\EventController::class, 'register'])->name('user.events.register');

    // Blood Requests
    Route::get('/requests', [BloodRequestController::class, 'index'])->name('user.requests.index');
    Route::get('/requests/create', [BloodRequestController::class, 'create'])->name('user.requests.create');
    Route::post('/requests', [BloodRequestController::class, 'store'])->name('user.requests.store');
    Route::post('/requests/{id}/cancel', [BloodRequestController::class, 'cancel'])->name('user.requests.cancel');

    // Donor Hub
    Route::get('/donor-hub', [DonorController::class, 'index'])->name('user.donor.index');
    Route::post('/donor-hub/register', [DonorController::class, 'register'])->name('user.donor.register');
    Route::post('/donor-hub/donations', [DonorController::class, 'recordDonation'])->name('user.donor.record');
    Route::get('/donor-hub/card.pdf', [DonorController::class, 'donorCard'])->name('user.donor.card');
});

// ─── Admin ─────────────────────────────────────────────────
// FIX: Merged duplicate route groups into a single group
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/blood-banks', [AdminBloodBankController::class, 'index'])->name('blood_banks.index');
    Route::post('/blood-banks/{id}/verify', [AdminBloodBankController::class, 'verify'])->name('blood_banks.verify');

    // Blood Requests Management
    Route::get('/requests', [\App\Http\Controllers\Admin\RequestController::class, 'index'])->name('requests.index');
    Route::post('/requests/{id}/cancel', [\App\Http\Controllers\Admin\RequestController::class, 'cancel'])->name('requests.cancel');

    // Users Management
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
    Route::post('/users/{id}/role', [\App\Http\Controllers\Admin\UserController::class, 'changeRole'])->name('users.change_role');
    Route::post('/users/{id}/block', [\App\Http\Controllers\Admin\UserController::class, 'toggleBlock'])->name('users.toggle_block');

    // Reports & Analytics
    Route::get('/reports', [\App\Http\Controllers\Admin\ReportsController::class, 'index'])->name('reports.index');

    // Blood Stock Overview
    Route::get('/stock', [\App\Http\Controllers\Admin\StockController::class, 'index'])->name('stock.index');

    // Events Management
    Route::get('/events', [\App\Http\Controllers\Admin\EventController::class, 'index'])->name('events.index');
    Route::post('/events/{id}/status', [\App\Http\Controllers\Admin\EventController::class, 'toggleStatus'])->name('events.status');

    // Announcements
    Route::get('/announcements', [\App\Http\Controllers\Admin\AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [\App\Http\Controllers\Admin\AnnouncementController::class, 'store'])->name('announcements.store');
    Route::post('/announcements/{id}/toggle', [\App\Http\Controllers\Admin\AnnouncementController::class, 'toggleActive'])->name('announcements.toggle');
    Route::delete('/announcements/{id}', [\App\Http\Controllers\Admin\AnnouncementController::class, 'destroy'])->name('announcements.destroy');
});

// ─── Blood Bank ─────────────────────────────────────────────
Route::middleware(['auth', 'blood_bank'])->prefix('blood-bank')->name('blood_bank.')->group(function () {
    Route::get('/dashboard', [BloodBankDashboard::class, 'index'])->name('dashboard');

    // Profile - FIX: added edit/update routes (previously only create existed)
    Route::get('/profile/create', [BloodBankProfileController::class, 'create'])->name('profile.create');
    Route::post('/profile', [BloodBankProfileController::class, 'store'])->name('profile.store');
    Route::get('/profile/edit', [BloodBankProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [BloodBankProfileController::class, 'update'])->name('profile.update');

    // Stock
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::post('/stock', [StockController::class, 'update'])->name('stock.update');
    Route::post('/stock/batches', [StockController::class, 'addBatch'])->name('stock.batches.store');

    // Events
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{id}/attendees', [EventController::class, 'attendees'])->name('events.attendees');
    Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');

    // Blood Requests (Fulfilled by Blood Banks)
    Route::get('/requests', [\App\Http\Controllers\BloodBank\RequestController::class, 'index'])->name('requests.index');
    Route::post('/requests/{id}/fulfill', [\App\Http\Controllers\BloodBank\RequestController::class, 'fulfill'])->name('requests.fulfill');

    // ── Inter-Bank Transfers ─────────────────────────────
    Route::get('/transfers', [TransferController::class, 'index'])->name('transfers.index');
    Route::post('/transfers', [TransferController::class, 'store'])->name('transfers.store');
    Route::post('/transfers/{id}/accept', [TransferController::class, 'accept'])->name('transfers.accept');
    Route::post('/transfers/{id}/decline', [TransferController::class, 'decline'])->name('transfers.decline');
    Route::post('/transfers/{id}/cancel', [TransferController::class, 'cancel'])->name('transfers.cancel');

    // ── Analytics Dashboard ──────────────────────────────
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    // ── Digital Records ──────────────────────────────────
    Route::get('/records', [RecordsController::class, 'index'])->name('records.index');
    Route::post('/records', [RecordsController::class, 'store'])->name('records.store');
    Route::delete('/records/{id}', [RecordsController::class, 'destroy'])->name('records.destroy');
    Route::get('/records/pdf', [RecordsController::class, 'pdf'])->name('records.pdf');

    // ── Ratings (Blood Bank sees own ratings) ────────────
    Route::get('/ratings', [RatingsController::class, 'index'])->name('ratings.index');
});

// ─── User: Rate a Blood Bank ─────────────────────────────
Route::middleware(['auth', 'verified', 'user'])->group(function () {
    Route::post('/rate-blood-bank/{bankId}', [RatingController::class, 'store'])->name('user.rate_bank');
});

require __DIR__.'/auth.php';