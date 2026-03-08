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
    Schema::create('attempts', function (Blueprint $table) {

        $table->engine = 'InnoDB';

        $table->id();

        $table->unsignedBigInteger('quiz_id');

        $table->string('student_name');
        $table->integer('score');
        $table->string('badge')->nullable();

        $table->timestamps();

        $table->foreign('quiz_id')
              ->references('id')
              ->on('quizzes')
              ->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};