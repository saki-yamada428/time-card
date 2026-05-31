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
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();

            // どのユーザーの勤怠か
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // 日付（1日1レコード）
            $table->date('date');

            // 備考
            $table->text('note')->nullable();

            // 承認状態
            // $table->enum('approval_status', ['pending', 'approved', 'rejected'])
            //         ->default('pending');

            // 承認者（未承認なら null）
            // $table->foreignId('approved_by')->nullable()->constrained('users');

            // 承認日時
            // $table->timestamp('approved_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
