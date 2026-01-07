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
        // Cambiar el enum para agregar 'portero'
        DB::statement("ALTER TABLE `users` CHANGE `role` `role` ENUM('user', 'admin', 'portero') NOT NULL DEFAULT 'user'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir a enum anterior sin 'portero'
        DB::statement("ALTER TABLE `users` CHANGE `role` `role` ENUM('user', 'admin') NOT NULL DEFAULT 'user'");
    }
};
