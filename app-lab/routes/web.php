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
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute prototipe Fase 2 (tanpa database)
|--------------------------------------------------------------------------
| Seluruh data berasal dari App\Support\MockData. Peran demo dibawa melalui
| query string `?as=` agar setiap halaman dapat dijelajahi tanpa login.
*/

Route::redirect('/', '/dashboard/asisten');

Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');

Route::get('/dashboard/{role}', Dashboard::class)
    ->whereIn('role', ['asisten', 'teknisi', 'kepala_lab', 'super_admin'])
    ->name('dashboard.role');

Route::get('/tickets', TicketIndex::class)->name('tickets.index');
Route::get('/tickets/create', TicketCreate::class)->name('tickets.create');
Route::get('/tickets/{code}', TicketShow::class)->name('tickets.show');

Route::get('/master', MasterIndex::class)->name('master.index');
Route::get('/users', UserIndex::class)
    ->middleware(['auth', 'active', 'role:super_admin'])
    ->name('users.index');
Route::get('/sla', SlaIndex::class)->name('sla.index');
