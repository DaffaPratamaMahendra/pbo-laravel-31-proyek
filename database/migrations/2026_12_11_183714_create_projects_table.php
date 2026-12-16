
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Pengguna yang membuat proyek
            $table->foreignId('created_by')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Informasi utama proyek
            $table->string('name');
            $table->text('description')->nullable();

            // Status proyek
            $table->string('status')->default('planning');

            // Jadwal proyek
            $table->date('start_date');
            $table->date('deadline');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
