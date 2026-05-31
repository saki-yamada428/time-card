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

        foreach ($users as $user) {
            $start = Carbon::parse('2026-04-01');
            $end   = Carbon::parse('2026-06-30');

            for ($date = $start; $date->lte($end); $date->addDay()) {
                AttendanceRecord::factory()->create([
                    'user_id' => $user->id,
                    'date'    => $date->toDateString(),
                ]);
            }
        }
    }
}
