<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->string('descripcion')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('productos')->whereNull('descripcion')->update(['descripcion' => '']);
        Schema::table('productos', function (Blueprint $table) {
            $table->string('descripcion')->nullable(false)->change();
        });
    }
};
