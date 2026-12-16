
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_updates', function (Blueprint $table) {
            $table->id();

            // Tugas yang mengalami pembaruan
            $table->foreignId('task_id')
                  ->constrained('tasks')
                  ->cascadeOnDelete();

            // Pengguna yang memperbarui progres
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Progres sebelum dan sesudah diperbarui
            $table->unsignedTinyInteger('old_progress');
            $table->unsignedTinyInteger('new_progress');

            // Catatan perkembangan pekerjaan
            $table->text('note')->nullable();

            // Hanya mencatat waktu pembuatan riwayat
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_updates');
    }
};
