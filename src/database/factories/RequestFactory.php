<?php

namespace Database\Factories;

use App\Models\Request;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\AttendanceRecord;

/**
 * @extends Factory<Request>
 */
class RequestFactory extends Factory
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
            // 'user_id' => User::factory(),
            'before_data' => [],
            'after_data' => [],
            'approval_status' => 'pending',
            'approved_by' => null,
            'approved_at' => null,
        ];
    }
}
