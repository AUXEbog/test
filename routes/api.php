<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// Импортируем наш контроллер
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Маршрут для получения текущего пользователя (можно удалить, если не нужен)
// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Регистрируем все CRUD-маршруты для задач одним методом
Route::apiResource('tasks', TaskController::class);

// Альтернативный вариант: можно явно прописать каждый маршрут для большей наглядности
// Route::get('/tasks', [TaskController::class, 'index']); // Получить все задачи
// Route::post('/tasks', [TaskController::class, 'store']); // Создать новую задачу
// Route::get('/tasks/{id}', [TaskController::class, 'show']); // Получить задачу по ID
// Route::put('/tasks/{id}', [TaskController::class, 'update']); // Обновить задачу
// Route::delete('/tasks/{id}', [TaskController::class, 'destroy']); // Удалить задачу