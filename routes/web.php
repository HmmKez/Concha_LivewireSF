<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Livewire\Posts\Table as PostTable;
use App\Livewire\Users\Table as UserTable;
use App\Livewire\Posts\CreatePost;

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::get('post', PostTable::class)->name('posts.index');

Route::get('post/create', CreatePost::class)->name('posts.create-post');

Route::get('users', UserTable::class)->name('users.index');



Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__.'/auth.php';
