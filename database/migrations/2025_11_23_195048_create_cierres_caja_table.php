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
        Schema::create('cierres_caja', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->unique();
            $table->decimal('monto_apertura', 12, 2)->default(0);
            $table->decimal('ventas_del_dia', 12, 2)->default(0);
            $table->decimal('monto_contado', 12, 2);
            $table->decimal('diferencia', 12, 2)->default(0);
            $table->text('observaciones')->nullable();
            $table->unsignedBigInteger('usuario_id');
            $table->timestamp('realizado_en');
            $table->timestamps();

            $table->foreign('usuario_id')->references('id')->on('usuarios')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cierres_caja');
    }
};
