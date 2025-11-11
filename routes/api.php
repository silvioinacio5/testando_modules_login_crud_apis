<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Nwidart\Modules\Facades\Module;
use App\Http\Controllers\Api\AuthController;

/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/

foreach (Module::allEnabled() as $module) {
    $routesPath = module_path($module->getName(), '/Routes/api.php');
    if (file_exists($routesPath)) {
        require $routesPath;
    }
}

// Rotas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rotas protegidas
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Exemplo de rota protegida
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});

Route::get('/docs', function () {
    return view('l5-swagger::index', [
        'documentationTitle' => 'API Documentation', // <-- nome correto
        'documentation' => 'default',
        'urlsToDocs' => [
            ['name' => 'Default', 'url' => config('l5-swagger.documentations.default.api.url')],
        ],
    ]);
});
