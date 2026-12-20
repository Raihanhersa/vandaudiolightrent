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
    Schema::create('portofolio_foto', function (Blueprint $table) {
        $table->increments('foto_id');
        $table->unsignedInteger('portofolio_id');
        $table->string('filename');
        $table->timestamps();

        $table->foreign('portofolio_id')
              ->references('portofolio_id')->on('portofolio')
              ->cascadeOnDelete();
    });
}

public function down(): void
{
    Schema::dropIfExists('portofolio_foto');
}
};
