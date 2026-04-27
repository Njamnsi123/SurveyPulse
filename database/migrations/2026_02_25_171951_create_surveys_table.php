<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('description')->nullable();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->enum('status', [
                'draft',
                'scheduled',
                'active',
                'closed'
            ])->default('draft');

            $table->index('status');
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();

            $table->integer('max_responses')->nullable();
            $table->boolean('is_anonymous')->default(false);

            //  Performance columns for dashboard
            $table->integer('total_responses')->default(0);
            $table->integer('completed_responses')->default(0);

            $table->timestamps();
            $table->softDeletes();
            $table->json('structure')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surveys');
    }
};