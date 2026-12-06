
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('practicum_id')
                ->constrained('practicums')
                ->restrictOnDelete();

            $table->foreignId('academic_period_id')
                ->constrained('academic_periods')
                ->restrictOnDelete();

            $table->foreignId('lecturer_id')
                ->constrained('pengelola_profiles')
                ->restrictOnDelete();

            $table->string('class_code', 30);

            $table->unique(
                ['practicum_id', 'academic_period_id', 'class_code'],
                'classes_practicum_period_code_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
