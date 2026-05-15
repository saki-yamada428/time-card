<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\AttendanceRecord;
// use App\Models\TimeRecord;
// use App\Models\Request;

class AttendanceRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        $start = Carbon::parse('2024-01-01');
        $end   = Carbon::parse('2024-03-31');

        foreach ($users as $user) {

            $date = $start->copy();

            while ($date->lte($end)) {

                if ($date->isWeekend()) {
                    $date->addDay();
                    continue;
                }

                AttendanceRecord::factory()->create([
                    'user_id' => $user->id,
                    'date' => $date->toDateString(),
                ]);

                $date->addDay();
            }
        }
    }
}
