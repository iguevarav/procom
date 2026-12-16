<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('operador');
        });

        Schema::table('orden_compra', function (Blueprint $table) {
            $table->foreignId('aprobado_por')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('aprobado_en')->nullable();
        });

        Schema::create('document_sequences', function (Blueprint $table) {
            $table->string('name')->primary();
            $table->unsignedBigInteger('last_number');
        });

        // Preserve existing numbers; never infer the next number from a deletable order.
        $lastNumber = (int) DB::table('orden_compra')->max('id');
        DB::table('orden_compra')->select('id', 'numero_documento')->orderBy('id')
            ->chunkById(500, function ($orders) use (&$lastNumber) {
                foreach ($orders as $order) {
                    if (preg_match('/^OC-(\d+)$/', $order->numero_documento, $matches)) {
                        $lastNumber = max($lastNumber, (int) $matches[1]);
                    }
                }
            });

        DB::table('document_sequences')->insert([
            'name' => 'orden_compra',
            'last_number' => $lastNumber,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('document_sequences');
        Schema::table('orden_compra', function (Blueprint $table) {
            $table->dropConstrainedForeignId('aprobado_por');
            $table->dropColumn('aprobado_en');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
