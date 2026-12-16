
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_members', function (Blueprint $table) {
            $table->id();

            // Relasi ke proyek
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->cascadeOnDelete();

            // Relasi ke anggota tim
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Tanggal anggota bergabung
            $table->date('joined_at')->useCurrent();

            $table->timestamps();

            // Mencegah anggota yang sama bergabung dua kali
            $table->unique(['project_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_members');
    }
};
