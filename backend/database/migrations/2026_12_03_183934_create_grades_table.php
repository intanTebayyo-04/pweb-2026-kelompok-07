
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();

            $table->foreignId('membership_id')
                ->unique()
                ->constrained('class_memberships')
                ->restrictOnDelete();

            $table->decimal('score', 5, 2);

            $table->enum('result', [
                'lulus',
                'tidak_lulus',
            ]);

            $table->foreignId('graded_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
