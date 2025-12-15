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
        Schema::create('job_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('jobs_workspace')->onDelete('cascade');
            $table->foreignId('rated_by')->constrained('users')->onDelete('cascade'); // Quien califica
            $table->foreignId('rated_user')->constrained('users')->onDelete('cascade'); // Quien es calificado
            $table->tinyInteger('rating')->unsigned(); // 1-5
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->unique(['job_id', 'rated_by']); // Solo una calificación por trabajo por usuario
            $table->index('rated_user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_ratings');
    }
};
