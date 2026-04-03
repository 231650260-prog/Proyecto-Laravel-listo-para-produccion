<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('accion');          // 'creado', 'actualizado', 'eliminado' 
            $table->string('modelo');          // 'Producto' 
            $table->unsignedBigInteger('modelo_id');
            $table->string('descripcion');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); 
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('activity_logs');
    }
};