<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            $table->string('origen');
            $table->string('destino');
            $table->decimal('peso', 8, 2);
            $table->string('dimensiones');
            $table->string('tipo');

            $table->string('estado')->default('pendiente');
            $table->dateTime('horario');

            $table->string('qr_code_path')->nullable();
            $table->string('pin_respaldo')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
