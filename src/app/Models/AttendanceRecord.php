<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AttendanceRecord extends Model
{
    use HasFactory;

    // 書き変え可能
    protected $fillable = [
        'user_id',
        'date',
        'note',
    ];

    // リレーション
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function timeRecords(){
        return $this->hasMany(TimeRecord::class,'attendance_id');
    }

    public function approver(){
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function request(){
        return $this->hasOne(Request::class,'attendance_id');
    }
}
