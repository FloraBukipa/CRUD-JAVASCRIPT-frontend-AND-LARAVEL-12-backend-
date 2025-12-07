<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Clear application cache:
Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    echo '<h1>Cache facade value cleared</h1>';
    Artisan::call('route:clear');
    echo '<h1>Route cache cleared</h1>';
    Artisan::call('view:clear');
    echo '<h1>View cache cleared</h1>';
    Artisan::call('config:cache');
    return '<h1>Clear Config cleared</h1>';
});


Route::get('/',[UserController::class,'index']);

 Route::get('/items/data', [UserController::class, 'getData']);

  Route::get('/items/{id}/edit', [UserController::class, 'show'])->name('items.edit');

Route::put('/items/{id}', [UserController::class, 'update'])->name('items.update');

Route::get('/delete/{id}', [UserController::class, 'destroy'])->name('items.destroy');

Route::get('/register', function () {
    return view('register');
});

Route::get('home', function () {
    return view('index');
})->name('home');


Route::post('/register',[UserController::class,'register']);

Route::post('/deleteuser',[UserController::class,'deleteUser']);