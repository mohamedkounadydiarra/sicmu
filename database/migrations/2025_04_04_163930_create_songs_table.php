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
        Schema::create('songs', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('description')->nullable();
    $table->decimal('price', 8, 2)->default(0.00);

    // Champs supplémentaires
    $table->string('duration', 10)->nullable();
    $table->integer('track_number')->nullable();
    $table->text('lyrics')->nullable();
    $table->integer('bpm')->nullable();
    $table->unsignedInteger('views_count')->default(0);
    $table->unsignedInteger('previews_count')->default(0);
    $table->string('artist')->nullable();
    $table->string('genre')->nullable();
    $table->year('year')->nullable();
    $table->string('audio_file')->nullable();
    $table->unsignedBigInteger('filesize')->nullable()->comment('Taille du fichier audio en octets');

    // 👉 colonne album_id doit être définie avant la contrainte
    $table->unsignedBigInteger('album_id')->nullable();

    $table->timestamps();

    // clé étrangère
    $table->foreign('album_id')
          ->references('id')
          ->on('albums')
          ->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};
