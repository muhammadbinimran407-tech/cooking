<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CookController;
Route::get('/', [CookController::class, 'index'])->name('home');
Route::get('/cook/detail/{khana:slug}', [CookController::class, 'show'])->name('cook-detail');
Route::get('/cook/about/', [CookController::class, 'show2'])->name('cook-about');
Route::get('/cook/contact/', [CookController::class, 'show3'])->name('cook-contact');
Route::get('/cook/sidebar/form/dishes/',[AdminController::class,'sidebar'])->name('formsidebardishes');
Route::get('/dish/create',[AdminController::class,'sidebar2'])->name('ordersidebar');
Route::get('/cook/sidebar/form/users',[AdminController::class,'sidebar3'])->name('userssidebar');
Route::get('/cook/sidebar/form/reviews',[AdminController::class,'sidebar4'])->name('reviewssidebar');
Route::get('/cook/sidebar/form/adddihes',[AdminController::class,'sidebar5'])->name('adddishes');
Route::get('/cook/dashboard',[AdminController::class,'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');
Route::post('/cook/dashboard/order/post',[AdminController::class,'dashboard23'])->middleware(['auth', 'verified'])->name('dashboard.create.post');
Route::get('/cook/dashboard/order/edit/{cook:id}',[CookController::class,'edit29'])->name('dashboard.edit');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
