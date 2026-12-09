<?php

use App\Livewire\Auth\LoginPage;
use App\Livewire\Customer\AccountLookbook;
use App\Livewire\Customer\BookingFlow;
use App\Livewire\Customer\HomePage;
use App\Livewire\Customer\LiveQueue;
use App\Livewire\Owner\OwnerPortal;
use App\Livewire\Reception\ReceptionPortal;
use App\Livewire\Staff\StaffPortal;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('customer.home');
Route::get('/book', BookingFlow::class)->name('customer.book');
Route::get('/queue', LiveQueue::class)->name('customer.queue');
Route::get('/account', AccountLookbook::class)->name('customer.account');

Route::get('/login', LoginPage::class)->name('auth.login');
Route::get('/reception', ReceptionPortal::class)->name('reception.portal');
Route::get('/staff', StaffPortal::class)->name('staff.portal');
Route::get('/owner', OwnerPortal::class)->name('owner.portal');
