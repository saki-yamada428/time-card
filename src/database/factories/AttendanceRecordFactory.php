<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\AttendanceRecord;

/**
 * @extends Factory<Model>
 */
class AttendanceRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // 'user_id' => User::factory(),
            'date' => fake()->dateTimeBetween('2026-04-01', '2026-06-30')->format('Y-m-d'),
            'note' => null,
            // 'approval_status' => 'pending',
            // 'approved_by' => null,
            // 'approved_at' => null,
        ];
    }
}
