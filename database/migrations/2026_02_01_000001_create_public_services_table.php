<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('public_services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('code', 20);
            $table->string('name');
            $table->string('department');
            $table->string('category')->index(); // kependudukan, perizinan, kesehatan, keuangan, pendidikan, sosial
            $table->string('summary');
            $table->text('description');
            $table->string('processing_time');
            $table->string('fee_info');
            $table->string('channel'); // Daring & Loket MPP, Daring 24 Jam, dll
            $table->json('requirements');
            $table->json('steps');
            $table->boolean('is_priority')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_services');
    }
};
