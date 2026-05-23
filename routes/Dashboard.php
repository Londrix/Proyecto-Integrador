use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    // Esto crea rutas para index, store, show, destroy, etc.
    Route::resource('dashboard', DashboardController::class);
});

