<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    /**
     * Просмотр списка всех задач (GET /tasks)
     */
    public function index(): JsonResponse
    {
        // Получаем все записи из таблицы `tasks`
        $tasks = Task::all();
        // Возвращаем JSON-ответ с массивом задач
        return response()->json(['tasks' => $tasks]);
    }

    /**
     * Создание новой задачи (POST /tasks)
     */
    public function store(Request $request): JsonResponse
    {
        // Проверяем и валидируем входные данные от запроса
        $validatedData = $request->validate([
            'title' => 'required|string|max:255', // Обязательное поле, строка, макс. 255 символов
            'description' => 'nullable|string',   // Необязательное поле, строка
            'status' => 'nullable|in:pending,in_progress,completed' // Необязательное, но должно быть из списка
        ]);

        // Создаем новую задачу в БД с проверенными данными
        $task = Task::create($validatedData);

        // Возвращаем JSON-ответ с сообщением и созданной задачей (код 201 - Created)
        return response()->json([
            'message' => 'Задача успешно создана!',
            'task' => $task
        ], 201);
    }

    /**
     * Просмотр одной задачи (GET /tasks/{id})
     */
    public function show($id): JsonResponse
    {
        // Ищем задачу по ID
        $task = Task::find($id);

        // Если задача не найдена, возвращаем ошибку 404
        if (!$task) {
            return response()->json(['message' => 'Задача не найдена.'], 404);
        }

        return response()->json(['task' => $task]);
    }

    /**
     * Обновление задачи (PUT /tasks/{id})
     */
    public function update(Request $request, $id): JsonResponse
    {
        // Ищем задачу по ID
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Задача не найдена.'], 404);
        }

        // Валидируем данные. 'sometimes' означает, что правило применяется, только если поле есть в запросе
        $validatedData = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|required|in:pending,in_progress,completed'
        ]);

        // Обновляем найденную задачу новыми данными
        $task->update($validatedData);

        return response()->json([
            'message' => 'Задача успешно обновлена!',
            'task' => $task
        ]);
    }

    /**
     * Удаление задачи (DELETE /tasks/{id})
     */
    public function destroy($id): JsonResponse
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json(['message' => 'Задача не найдена.'], 404);
        }

        // Удаляем задачу из БД
        $task->delete();

        return response()->json(['message' => 'Задача успешно удалена!']);
    }
}