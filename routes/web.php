<?php
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::public.announcement')->name('announcement');
Route::livewire('/dashboard','pages::admin.dashboard')->name('admin.dashboard');
