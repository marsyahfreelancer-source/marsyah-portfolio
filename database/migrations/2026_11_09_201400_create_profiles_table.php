<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('roles')->nullable();       // teks yang diketik otomatis di hero
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->boolean('available')->default(true);
            $table->string('cv')->nullable();         // path file CV
            $table->string('email')->nullable();
            $table->string('avatar')->nullable();
            $table->year('started_year')->nullable(); // untuk hitung "tahun belajar"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
