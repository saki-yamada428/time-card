<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'string',
        ];
    }

    // リレーション
    public function AttendanceRecord(){
        return $this->hasMany(AttendanceRecord::class);
    }

    public function requests()
    {
        return $this->hasMany(Request::class);
    }

    // 承認者として紐づく（approved_by）
    public function approvedAttendances()
    {
        return $this->hasMany(AttendanceRecord::class, 'approved_by');
    }

    public function approvedRequests()
    {
        return $this->hasMany(Request::class, 'approved_by');
    }
}
