<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_estacaos_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estacoes', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamps();
        });
    }
    // ...
};
