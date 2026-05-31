<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Request extends Model
{
    use HasFactory;

    protected $fillable = [
        'attendance_id',
        'user_id',
        'before_data',
        'after_data',
        'approval_status',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'before_data' => 'array',
        'after_data' => 'array',
    ];

    // リレーション
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function attendanceRecord(){
        return $this->belongsTo(AttendanceRecord::class,'attendance_id');
    }

    public function approver(){
        return $this->belongsTo(User::class,'approved_by');
    }
}
