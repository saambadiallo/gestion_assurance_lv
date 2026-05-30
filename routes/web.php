<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get("/assurance",[\App\Http\Controllers\assuranceController::class,'index'])->name('assurances')->middleware(['auth', 'verified']);
Route::get('pageEditAssurance/{id}',[\App\Http\Controllers\assuranceController::class,'edit'])->name('pageEditAssurance')->middleware(['auth', 'verified']);
Route::get('pageAddAssurance',[\App\Http\Controllers\assuranceController::class,'create'])->name('pageAddAssurance')->middleware(['auth', 'verified']);
Route::delete('supAssurance/{id}',[\App\Http\Controllers\assuranceController::class,'destroy'])->name('supAssurance')->middleware(['auth', 'verified']);
Route::post('upgradedAssurance',[\App\Http\Controllers\assuranceController::class,'store'])->name('upgradedAssurance')->middleware(['auth', 'verified']);
Route::put('editAssurance',[\App\Http\Controllers\assuranceController::class,'update'])->name('editAssurance')->middleware(['auth', 'verified']);
Route::get('GestionAssurance',[\App\Http\Controllers\assuranceController::class,'index'])->name('GestionAssurance')->middleware(['auth', 'verified']);

//Gestion des types d'assurance
Route::get('gestionType',[\App\Http\Controllers\TypeAssuranceController::class,'index'])->name('type_assurances')->middleware(['auth', 'verified']);
Route::delete('deleteType/{id}',[\App\Http\Controllers\TypeAssuranceController::class,'destroy'])->name('deleteType')->middleware(['auth', 'verified']);
Route::post('sauvegardeType',[\App\Http\Controllers\TypeAssuranceController::class,'store'])->name('sauvegardeType')->middleware(['auth', 'verified']);
Route::get('pageAddType',[\App\Http\Controllers\typeAssuranceController::class,'create'])->name('pageAddType')->middleware(['auth', 'verified']);
Route::get('pageEditType/{id}',[\App\Http\Controllers\typeAssuranceController::class,'edit'])->name('pageEditType')->middleware(['auth', 'verified']);
Route::put('editType',[\App\Http\Controllers\typeAssuranceController::class,'update'])->name('editType')->middleware(['auth', 'verified']);
Route::get('pageAssuranceAssocie/{id}',[\App\Http\Controllers\typeAssuranceController::class,'association'])->name('pageAssuranceAssocie')->middleware(['auth', 'verified']);


require __DIR__.'/auth.php';
