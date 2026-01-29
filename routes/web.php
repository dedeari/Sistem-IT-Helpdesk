<?php

use App\Livewire\Admin\UserManagement;
use App\Livewire\Dashboard\AdminDashboard;
use App\Livewire\Dashboard\ItSupportDashboard;
use App\Livewire\Dashboard\UserDashboard;
use App\Livewire\Tickets\TicketCreate;
use App\Livewire\Tickets\TicketDetail;
use App\Livewire\Tickets\TicketList;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', function () {
        return match(auth()->user()->role->value) {
            'admin' => redirect()->route('admin.dashboard'),
            'it_support' => redirect()->route('it-support.dashboard'),
            default => redirect()->route('user.dashboard'),
        };
    })->name('dashboard');

    Route::get('/user/dashboard', UserDashboard::class)
        ->middleware('check.role:user')
        ->name('user.dashboard');

    Route::get('/it-support/dashboard', ItSupportDashboard::class)
        ->middleware('check.role:it_support')
        ->name('it-support.dashboard');

    Route::get('/admin/dashboard', AdminDashboard::class)
        ->middleware('check.role:admin')
        ->name('admin.dashboard');

    // User Management (Admin Only)
    Route::get('/admin/users', UserManagement::class)
        ->middleware('check.role:admin')
        ->name('admin.users');

    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile');

    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/', TicketList::class)->name('index');
        Route::get('/create', TicketCreate::class)->name('create');
        Route::get('/{ticket}', TicketDetail::class)->name('detail');
    });
});

if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}