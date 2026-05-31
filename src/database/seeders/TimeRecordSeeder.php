<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// use App\Models\User;
use App\Models\AttendanceRecord;
use App\Models\TimeRecord;
// use App\Models\Request;

class TimeRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $attendances = AttendanceRecord::all();

        foreach ($attendances as $attendance) {

            $date = $attendance->date;

            $events = [
                ['type' => 'work_start',  'time' => '09:00'],
                ['type' => 'break_start1', 'time' => '12:00'],
                ['type' => 'break_end1',   'time' => '13:00'],
                ['type' => 'work_end',    'time' => '18:00'],
            ];

            foreach ($events as $event) {
                TimeRecord::factory()->create([
                    'attendance_id' => $attendance->id,
                    'type' => $event['type'],
                    'timestamp' => $date . ' ' . $event['time'],
                ]);
            }
        }
    }
}
