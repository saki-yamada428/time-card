<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\AttendanceRecord;

class AttendanceController extends Controller
{
    public function index()
    {
        return view('attendance.index');
    }

    public function list()
    {
        $user = Auth::user();

        $records = AttendanceRecord::with('timeRecords')
            ->where('user_id',$user->id)
            ->orderBy('date')
            ->get();

        return view('attendance.list', compact('records'));
    }
}
