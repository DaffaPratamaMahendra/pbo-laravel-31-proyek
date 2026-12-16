
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // Relasi ke proyek
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->restrictOnDelete();

            // Pengguna yang bertanggung jawab
            $table->foreignId('assigned_to')
                  ->nullable()
                  ->constrained('users')
                  ->restrictOnDelete();

            // Pengguna yang membuat tugas
            $table->foreignId('created_by')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Informasi tugas
            $table->string('title');
            $table->text('description')->nullable();

            // Jenis tugas
            $table->string('task_type');

            // Prioritas tugas
            $table->string('priority')->default('medium');

            // Status pengerjaan
            $table->string('status')->default('todo');

            // Progres pekerjaan (0 sampai 100)
            $table->unsignedTinyInteger('progress')->default(0);

            // Jadwal pengerjaan
            $table->date('start_date')->nullable();
            $table->date('deadline');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
