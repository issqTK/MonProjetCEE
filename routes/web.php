<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EligibiliteController;

use App\Mail\EligibiliteConfirmation;
use App\Models\Eligibilite;

Route::get('/preview-mail', function () {
    $lead = Eligibilite::first(); // or make a fake object
    
    return new EligibiliteConfirmation($lead);
});

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::middleware(['auth'])->get('/dashboard', [EligibiliteController::class, 'dashboard'])->name('dashboard');
Route::middleware(['auth'])->post('/send-mail', [EligibiliteController::class, 'sendMail'])->name('send.mail');
Route::middleware(['auth'])->get('/eligibilite/clear', [EligibiliteController::class, 'clear'])->name('eligibilite.clear');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/eligibilite', [EligibiliteController::class, 'submit'])->name('eligibilite.submit');

Route::view('/thank-you', 'ThankYou')->name('eligibilite.thanks');





require __DIR__.'/auth.php';
