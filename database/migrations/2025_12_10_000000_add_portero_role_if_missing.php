<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Asegurar que el enum incluya 'portero'. Si ya existe, este statement no falla.
        DB::statement("ALTER TABLE `users` CHANGE `role` `role` ENUM('user','admin','portero') NOT NULL DEFAULT 'user'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir a enum sin 'portero' (esto puede causar truncamiento si existen filas con 'portero').
        DB::statement("ALTER TABLE `users` CHANGE `role` `role` ENUM('user','admin') NOT NULL DEFAULT 'user'");
    }
};
