<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TimeRecord extends Model
{
    use HasFactory;

    protected $casts = [
        'timestamp' => 'datetime',
    ];

    // 書き変え可能
    protected $fillable = [
        'attendance_id',
        'type',
        'timestamp',
    ];

    // リレーション
    public function attendanceRecords(){
        return $this->belongsTo(AttendanceRecord::class,'attendance_id');
    }
}
