<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Lead;
use App\Http\Controllers\BlogController;


/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('pages.home');
});

Route::view('/about', 'pages.about');
Route::view('/services', 'pages.services');
Route::view('/plans', 'pages.plans');
Route::get('/careers', function () {
    $jobs = collect([]);
    return view('pages.careers', compact('jobs'));
});
Route::view('/blog', 'pages.blog');
Route::view('/contact', 'pages.contact');

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Admin Applications
    |--------------------------------------------------------------------------
    */

    

  
});


Route::post('/contact-submit',
    [ContactController::class, 'store'])
    ->name('contact.submit');

    Route::get('/admin/applications', function () {

    $applications =
    \App\Models\JobApplication::latest()->get();

    return view(
        'admin.applications',
        compact('applications')
    );
});


Route::post('/career/apply',
[CareerController::class,'apply'])
->name('career.apply');

Route::get('/blog',
    [BlogController::class,'index']);

Route::get('/blog/{slug}',
    [BlogController::class,'show']);


require __DIR__.'/auth.php';