<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('contacts', function (Blueprint $table) {
        $table->id();
        $table->string('whatsapp_id')->unique(); // ID que da Meta (ej: 56912345678)
        $table->string('phone'); // Número formateado
        $table->string('name')->nullable(); // Nombre que pongamos nosotros
        $table->string('profile_name')->nullable(); // Nombre que tiene en WhatsApp
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};