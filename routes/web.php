<?php

use App\Http\Controllers\CoefficientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\ExamenController;
use App\Http\Controllers\MatiereController;
use App\Models\Coefficient;
use App\Models\Etudiant;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Authentication routes
Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('auth.logout');
Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegistrationForm'])->name('auth.register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('auth.register.submit');

// Protected dashboard route
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dash.index')
    ->middleware('auth');

Route::resource('etudiants', EtudiantController::class)
    ->middleware(['auth', 'role:admin']);
Route::resource('classes', ClasseController::class)
    ->middleware(['auth', 'role:admin']);
Route::resource('enseignants', EnseignantController::class)
    ->middleware(['auth', 'role:admin']);


Route::get('/coefficient', [CoefficientController::class, 'index'])
    ->name('coef.index')
    ->middleware(['auth', 'role:admin']);
Route::get('/coefficient/create', [CoefficientController::class, 'create'])
    ->name('coef.create')
    ->middleware(['auth', 'role:admin']);
Route::post('/coefficient', [CoefficientController::class, 'store'])
    ->name('coef.store')
    ->middleware(['auth', 'role:admin']);
Route::get('/coefficients/{id_classe}/{id_matiere}', [CoefficientController::class, 'getCoefficient'])
    ->middleware(['auth', 'role:admin']);

Route::resource('/matiere', MatiereController::class)
    ->middleware(['auth', 'role:admin']);
// Route::get('/matiere', [MatiereController::class, 'index'])->name('mat.index');
// Route::get('/matiere/create', [MatiereController::class, 'create'])->name('mat.create');
// Route::post('/matiere', [MatiereController::class, 'store'])->name('mat.store');


Route::get('/note', [ExamenController::class, 'index'])
    ->name('exam.index')
    ->middleware('auth');
Route::get('/note/create', [ExamenController::class, 'create'])
    ->name('exam.create')
    ->middleware('auth');
Route::post('/note', [ExamenController::class, 'store'])
    ->name('exam.store')
    ->middleware('auth');




Route::get('/exam/select-class', [ExamenController::class, 'selectClass'])
    ->name('exam.select_class')
    ->middleware('auth');
Route::get('/exam/select-matiere', [ExamenController::class, 'selectMatiere'])
    ->name('exam.select_matiere')
    ->middleware('auth');




// Route::get('/note/create', [ExamenController::class, 'create'])->name('notes.create');
Route::post('/note/store', [ExamenController::class, 'store'])
    ->name('notes.store')
    ->middleware('auth');


// Route::get('bulletin/{id_etudiant}', [ExamenController::class, 'showBulletin'])->name('bulletin.show');
Route::get('/bulletin/{id_etudiant}/{id_classe}', [ExamenController::class, 'showBulletin'])
    ->name('bulletin.show')
    ->middleware('auth');

