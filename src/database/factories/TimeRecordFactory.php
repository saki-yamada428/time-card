<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\AttendanceRecord;

/**
 * @extends Factory<Model>
 */
class TimeRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'attendance_id' => AttendanceRecord::factory(),
            'type'          => fake()->randomElement([
                                'work_start','break_start','break_end','work_end']),
            'timestamp' => fake()->dateTimeBetween('2026-04-01','2026-06-30'),
        ];
    }
}
