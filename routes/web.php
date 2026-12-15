<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// User Routes
Route::view('/', 'user.home')->name('home');
Route::view('/about', 'user.about')->name('about');
Route::view('/services', 'user.services')->name('services');
Route::view('/work', 'user.work')->name('work');
Route::get('/work/{slug}', function (string $slug) {
    return view('user.project-detail', ['slug' => $slug]);
})->name('work.detail');
Route::view('/journal', 'user.journal')->name('journal');
Route::get('/journal/{slug}', function (string $slug) {
    return view('user.article-detail', ['slug' => $slug]);
})->name('journal.detail');
Route::view('/contact', 'user.contact')->name('contact');

// Admin Auth (Simulated)
Route::view('/admin/login', 'admin.login')->name('admin.login');
Route::post('/admin/login', function (Request $request) {
    if ($request->input('username') === 'zforz' && $request->input('password') === '07062009') {
        session(['admin_logged_in' => true]);
        return redirect()->route('admin.dashboard');
    }
    return back()->with('error', 'Invalid username or password.');
})->name('admin.login.submit');
Route::get('/admin/logout', function () {
    session()->forget('admin_logged_in');
    return redirect()->route('admin.login');
})->name('admin.logout');

// Admin Routes (Prefix /admin)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'admin.dashboard')->name('dashboard');
    Route::view('/projects', 'admin.projects')->name('projects');
    Route::view('/projects/create', 'admin.add-edit-project')->name('projects.create');
    Route::get('/projects/{id}/edit', function (string $id) {
        return view('admin.add-edit-project', ['id' => $id]);
    })->name('projects.edit');
    Route::view('/categories', 'admin.categories')->name('categories');
    Route::view('/categories/create', 'admin.categories-form')->name('categories.create');
    Route::get('/categories/{id}/edit', function (string $id) {
        return view('admin.categories-form', ['id' => $id]);
    })->name('categories.edit');
    Route::view('/services', 'admin.services')->name('services');
    Route::view('/journal', 'admin.journal')->name('journal');
    Route::view('/testimonials', 'admin.testimonials')->name('testimonials');
    Route::view('/testimonials/create', 'admin.testimonials-form')->name('testimonials.create');
    Route::get('/testimonials/{id}/edit', function (string $id) {
        return view('admin.testimonials-form', ['id' => $id]);
    })->name('testimonials.edit');
    Route::view('/media', 'admin.media')->name('media');
    Route::view('/messages', 'admin.messages')->name('messages');
    Route::view('/profile', 'admin.profile')->name('profile');
    Route::view('/settings', 'admin.settings')->name('settings');
});
