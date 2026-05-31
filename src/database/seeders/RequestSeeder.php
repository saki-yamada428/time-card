<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// use App\Models\User;
use App\Models\AttendanceRecord;
// use App\Models\TimeRecord;
use App\Models\Request;

class RequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ランダムに 20 件の勤怠を選ぶ
        $attendances = AttendanceRecord::inRandomOrder()->take(20)->get();

        foreach ($attendances as $attendance) {

            // 修正前のデータ（例：出勤時間）
            $beforeStart = $attendance->timeRecords()
                ->where('type', 'work_start')
                ->first()
                ->timestamp
                ->toDateTimeString();

            // 修正後のデータ（例：8:00 に直す）
            $afterStart = $attendance->date . ' 08:00:00';

            Request::factory()->create([
                'attendance_id' => $attendance->id,
                'user_id' => $attendance->user_id,

                'before_data' => [
                    'work_start' => $beforeStart,
                ],

                'after_data' => [
                    'work_start' => $afterStart,
                ],

                'approval_status' => 'pending',
                'approved_by' => null,
                'approved_at' => null,
            ]);
        }
    }
}
