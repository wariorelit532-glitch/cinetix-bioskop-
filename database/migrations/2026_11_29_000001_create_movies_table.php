<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('genre');
            $table->integer('duration'); // dalam menit
            $table->decimal('rating', 3, 1)->default(8.0);
            $table->string('age_rating', 10)->default('13+');
            $table->date('release_date');
            $table->text('synopsis');
            $table->string('poster_url', 500);
            $table->string('banner_url', 500)->nullable();
            $table->string('trailer_url', 500);
            $table->decimal('price', 10, 2)->default(45000);
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_showing')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
