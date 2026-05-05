use App\Http\Controllers\OfertaController;

Route::resource('ofertas', OfertaController::class)->except(['create', 'edit']);
// Si quieres listar ofertas por empresa:
Route::get('empresas/{id_empresa}/ofertas', [OfertaController::class, 'index'])->name('empresas.ofertas');