<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Client;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Freelancer;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('how-it-works');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactStore'])->middleware('throttle:5,1')->name('contact.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->middleware('role:admin,client,freelancer')->name('dashboard');

    Route::middleware('role:client')->prefix('client')->name('client.')->group(function () {
        Route::resource('projects', Client\ProjectController::class);
        Route::patch('projects/{project}/complete', [Client\ProjectController::class, 'complete'])->name('projects.complete');
        Route::post('proposals/{proposal}/accept', [Client\ProposalController::class, 'accept'])->name('proposals.accept');
        Route::post('proposals/{proposal}/reject', [Client\ProposalController::class, 'reject'])->name('proposals.reject');
    });

    Route::middleware('role:freelancer')->prefix('freelancer')->name('freelancer.')->group(function () {
        Route::get('proposals', [Freelancer\ProposalController::class, 'index'])->name('proposals.index');
        Route::post('projects/{project}/proposals', [Freelancer\ProposalController::class, 'store'])->name('proposals.store');
        Route::delete('proposals/{proposal}', [Freelancer\ProposalController::class, 'destroy'])->name('proposals.destroy');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('projects', [Admin\ProjectController::class, 'index'])->name('projects.index');
        Route::get('projects/{project}', [Admin\ProjectController::class, 'show'])->name('projects.show');
        Route::patch('projects/{project}/approve', [Admin\ProjectController::class, 'approve'])->name('projects.approve');
        Route::patch('projects/{project}/reject', [Admin\ProjectController::class, 'reject'])->name('projects.reject');

        Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
        Route::patch('users/{user}/toggle', [Admin\UserController::class, 'toggle'])->name('users.toggle');

        Route::resource('categories', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
        Route::delete('messages/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');
    });
});