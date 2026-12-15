<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::table('roles')->where('nombre', 'Consultor')->exists()) {
            DB::table('roles')->insert([
                'nombre' => 'Consultor',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('roles')->where('nombre', 'Consultor')->delete();
    }
};
