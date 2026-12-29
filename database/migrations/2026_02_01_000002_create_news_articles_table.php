<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_articles', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('release_number', 40);
            $table->string('title');
            $table->string('category')->index(); // Kebijakan, Infrastruktur, Layanan Publik, Ekonomi Daerah
            $table->string('summary');
            $table->text('body');
            $table->string('author_unit');
            $table->date('published_at');
            $table->boolean('is_headline')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_articles');
    }
};
