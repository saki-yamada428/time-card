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
        Schema::create('requests', function (Blueprint $table) {
            $table->id();

            // どの勤怠レコードの修正か
            $table->foreignId('attendance_id')
                ->constrained('attendance_records')
                ->onDelete('cascade');

            // 申請者
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // 修正前のデータ（JSON）
            $table->json('before_data');

            // 修正後のデータ（JSON）
            $table->json('after_data');

            // 承認状態
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])
                ->default('pending');

            // 承認者
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users');

            // 承認日時
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
