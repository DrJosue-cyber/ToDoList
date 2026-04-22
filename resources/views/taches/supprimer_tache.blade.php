Route::get('/', function(){
    return view('accueil');
})->name("accueil");
Route::put('/taches/{id}/statut', [TacheController::class, 'updateStatut'])
    ->name('taches.updateStatut');

Route::resource('taches', TacheController::class);