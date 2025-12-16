<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modificar el enum de status para incluir 'pending-approval'
        DB::statement("ALTER TABLE jobs_workspace MODIFY COLUMN status ENUM('published', 'in-progress', 'pending-approval', 'completed', 'cancelled') NOT NULL DEFAULT 'published'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Volver al enum original
        DB::statement("ALTER TABLE jobs_workspace MODIFY COLUMN status ENUM('published', 'in-progress', 'completed', 'cancelled') NOT NULL DEFAULT 'published'");
    }
};
