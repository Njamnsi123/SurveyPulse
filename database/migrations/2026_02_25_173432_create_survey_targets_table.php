<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('survey_targets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('survey_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('department');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_targets');
    }
};