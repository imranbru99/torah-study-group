<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chevruta_pairs', function (Blueprint $table) {
            $table->id();
            $table->string('pair_name');
            $table->string('text_name');
            $table->date('next_on')->nullable();
            $table->string('place_name');
            $table->string('daf_or_parasha');
            $table->boolean('weekly')->default(false);
            $table->text('question')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chevruta_pairs');
    }
};
