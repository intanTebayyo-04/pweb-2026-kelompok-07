
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meetings', function (Blueprint $table) {
            // Waktu pelaksanaan praktikum
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();

            // Status pertemuan
            $table->string('status', 20)->default('terjadwal');

            // Index untuk membantu pencarian jadwal
            $table->index(
                ['class_id', 'meeting_date'],
                'meetings_class_date_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('meetings', function (Blueprint $table) {
            $table->dropIndex('meetings_class_date_index');

            $table->dropColumn([
                'start_time',
                'end_time',
                'status',
            ]);
        });
    }
};
