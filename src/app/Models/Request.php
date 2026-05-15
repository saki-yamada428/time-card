<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Request extends Model
{
    use HasFactory;

    protected $casts = [
        'before_data' => 'array',
        'after_data' => 'array',
    ];

    // リレーション
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function attendanceRecords(){
        return $this->belongsTo(AttendanceRecord::class,'attendance_id');
    }

    public function approver(){
        return $this->belongsTo(User::class,'approved_by');
    }
}
