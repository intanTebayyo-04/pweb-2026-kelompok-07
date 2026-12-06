<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_component_scores', function (Blueprint $table) {
            $table->id();

            $table->foreignId('component_id')
                ->constrained('grade_components')
                ->restrictOnDelete();

            $table->foreignId('membership_id')
                ->constrained('class_memberships')
                ->restrictOnDelete();

            $table->decimal('score', 5, 2);

            $table->foreignId('graded_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->unique(
                ['component_id', 'membership_id'],
                'grade_component_scores_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_component_scores');
    }
};
