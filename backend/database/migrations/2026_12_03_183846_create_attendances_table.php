
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('meeting_id')
                ->constrained('meetings')
                ->restrictOnDelete();

            $table->foreignId('membership_id')
                ->constrained('class_memberships')
                ->restrictOnDelete();

            $table->enum('status', [
                'hadir',
                'izin',
                'sakit',
                'alpa',
            ]);

            $table->foreignId('recorded_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->unique(
                ['meeting_id', 'membership_id'],
                'attendances_meeting_membership_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
