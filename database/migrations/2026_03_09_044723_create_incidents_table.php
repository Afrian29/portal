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
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role'); // Siswa / Guru / Staf / Orang Tua
            $table->string('class_nip')->nullable();
            $table->string('service_name'); // e.g., 'E-Raport', 'LMS'
            $table->string('category'); // e.g., 'Lupa Password'
            $table->text('description');
            $table->string('media_path')->nullable(); // For screenshots
            $table->boolean('is_resolved')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
