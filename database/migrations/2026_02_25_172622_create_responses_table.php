<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('responses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('survey_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->index('survey_id');
            $table->index('submitted_at');


            $table->boolean('is_completed')->default(false);

            $table->integer('time_taken')->nullable(); // in seconds

            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();

            // Prevent duplicate submissions
            $table->unique(['survey_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('responses');
    }
};