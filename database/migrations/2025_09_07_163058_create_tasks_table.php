<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id(); // Создает автоинкрементный первичный ключ `id`
        $table->string('title'); // Строковое поле для заголовка задачи
        $table->text('description')->nullable(); // Текстовое поле для описания, может быть пустым
        $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
        $table->timestamps(); // Автоматически создает поля created_at и updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
