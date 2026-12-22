<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Dashboard;
use App\Livewire\Master\Index as MasterIndex;
use App\Livewire\Sla\Index as SlaIndex;
use App\Livewire\Tickets\Create as TicketCreate;
use App\Livewire\Tickets\Index as TicketIndex;
use App\Livewire\Tickets\Show as TicketShow;
use App\Livewire\Users\Index as UserIndex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::post('/logout', function () {
    Auth::guard('web')->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::post('/notifications/read-all', function () {
        auth()->user()->unreadNotifications->markAsRead();

        return back();
    })->name('notifications.read-all');

    Route::get('/notifications/{notification}', function (string $notification) {
        $record = auth()->user()->notifications()->findOrFail($notification);
        $record->markAsRead();

        return redirect($record->data['url'] ?? route('dashboard'));
    })->name('notifications.open');

    Route::get('/tickets', TicketIndex::class)->name('tickets.index');
    Route::get('/tickets/create', TicketCreate::class)
        ->middleware('role:asisten,kepala_lab,super_admin')
        ->name('tickets.create');
    Route::get('/tickets/{code}', TicketShow::class)->name('tickets.show');

    Route::get('/master', MasterIndex::class)
        ->middleware('role:kepala_lab,super_admin')
        ->name('master.index');

    Route::get('/sla', SlaIndex::class)
        ->middleware('role:kepala_lab,super_admin')
        ->name('sla.index');

    Route::get('/users', UserIndex::class)
        ->middleware('role:super_admin')
        ->name('users.index');
});
