
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('class_id')
                ->constrained('classes')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('meeting_number');

            $table->date('meeting_date');

            $table->string('topic')->nullable();

            $table->unique(
                ['class_id', 'meeting_number'],
                'meetings_class_number_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
