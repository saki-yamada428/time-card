<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('time_records', function (Blueprint $table) {
            $table->id();

            // どの勤怠レコードに属するか
            $table->foreignId('attendance_id')
                ->constrained('attendance_records')
                ->onDelete('cascade');

            // イベント種別
            $table->enum('type', ['work_start','work_end','break_start1','break_end1','break_start2','break_end2']);

            // イベントの時刻
            $table->timestamp('timestamp');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('time_records');
    }
};
