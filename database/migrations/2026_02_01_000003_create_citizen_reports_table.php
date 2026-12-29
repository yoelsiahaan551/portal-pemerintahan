<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citizen_reports', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 30)->unique();
            $table->string('reporter_name');
            $table->string('reporter_email');
            $table->string('reporter_phone', 30)->nullable();
            $table->string('category')->index(); // infrastruktur, layanan_publik, kesehatan, ketertiban, lingkungan
            $table->string('district');
            $table->string('subject');
            $table->text('description');
            $table->string('status')->default('diterima'); // diterima, diverifikasi, dalam_penanganan, selesai
            $table->string('assigned_unit')->nullable();
            $table->text('official_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citizen_reports');
    }
};
