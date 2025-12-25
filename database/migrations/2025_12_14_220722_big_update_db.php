<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('film_actors', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('surname');
            $table->enum('role', ['actor', 'producer', 'director']);
            $table->timestamps();
        });

        Schema::create('film_genres', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('genre');
            $table->timestamps();
        });

        Schema::create('movie_actor', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('movie_id')->unsigned();
            $table->bigInteger('actor_id')->unsigned();
            $table->timestamps();

            $table->foreign('movie_id')->references('movie_id')->on('movies')->onDelete('cascade');
            $table->foreign('actor_id')->references('id')->on('film_actors')->onDelete('cascade');
        });

        Schema::create('movie_genre', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('movie_id')->unsigned();
            $table->bigInteger('genre_id')->unsigned();
            $table->timestamps();

            $table->foreign('movie_id')->references('movie_id')->on('movies')->onDelete('cascade');
            $table->foreign('genre_id')->references('id')->on('film_genres')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movie_genre');
        Schema::dropIfExists('movie_actor');
        Schema::dropIfExists('film_genres');
        Schema::dropIfExists('film_actors');
    }
};