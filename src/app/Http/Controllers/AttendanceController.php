<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\AttendanceRecord;
use App\Models\TimeRecord;

// 勤怠修正リクエストモデルとHTTP/Requestと被らないように命名
use App\Models\Request as AttendanceRequest;

use Carbon\Carbon;

class AttendanceController extends Controller
{
    // 一般ユーザー-------------------------------------------------------
    // 勤怠ページ
    public function home()
    {
        $user = auth()->user();
        $today = now()->toDateString();

        $attendance = AttendanceRecord::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        $status = $attendance ? $this->getTodayStatus($attendance) : 'not_worked';

        return view('attendance.home', compact('status'));
    }

    // 勤怠登録
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:work_start,work_end,break_start1,break_end1,break_start2,break_end2',
        ]);

        $user = auth()->user();
        $today = now()->toDateString();

        // 今日の AttendanceRecord を取得 or 作成
        $attendance = AttendanceRecord::firstOrCreate(
            [
                'user_id' => $user->id,
                'date'    => $today,
            ],
            [
                'user_id' => $user->id,
                'date'    => $today,
                'note' => null,
            ]
        );

        // TimeRecord を作成
        TimeRecord::create([
            'attendance_id'   => $attendance->id,
            'type'      => $request->type,
            'timestamp' => now(),
        ]);

        return back()->with('success', '打刻しました');
    }

    // 現在の勤怠の状態を取得
    private function getTodayStatus($attendance)
    {
        $records = $attendance->timeRecords()->orderBy('timestamp')->get();

        $hasWorkStart = $records->contains('type', 'work_start');
        $hasWorkEnd   = $records->contains('type', 'work_end');

        $hasBreakStart1 = $records->contains('type', 'break_start1');
        $hasBreakEnd1   = $records->contains('type', 'break_end1');

        $hasBreakStart2 = $records->contains('type', 'break_start2');
        $hasBreakEnd2   = $records->contains('type', 'break_end2');

        if (!$hasWorkStart) {
            return 'not_worked';
        }

        if ($hasWorkEnd) {
            return 'finished';
        }

        // 休憩1回目中
        if ($hasBreakStart1 && !$hasBreakEnd1) {
            return 'on_break1';
        }

        // 休憩1回目終了後（2回目まだ）
        if ($hasBreakStart1 && $hasBreakEnd1 && !$hasBreakStart2) {
            return 'after_break1';
        }

        // 休憩2回目中
        if ($hasBreakStart2 && !$hasBreakEnd2) {
            return 'on_break2';
        }

        // 休憩2回目終了後 → 退勤のみ
        if ($hasBreakStart2 && $hasBreakEnd2) {
            return 'working_after_break2'; // 退勤のみ表示
        }

        // 出勤後（休憩前）
        return 'working';
    }

    // 勤怠一覧ページ
    public function list(Request $request)
    {
        $user = Auth::user();

        // 表示したい年月（例：2026-05）
        $month = Carbon::parse($request->input('month', now()->format('Y-m')));

        // 月初と月末を求める
        $start = Carbon::parse($month . '-01')->startOfMonth();
        $end   = Carbon::parse($month . '-01')->endOfMonth();

        $records = AttendanceRecord::with('request')
            ->where('user_id',$user->id)
            ->whereBetween('date', [$start, $end])
            ->orderBy('date') //日付順に並べる
            ->get();

        // 各 AttendanceRecord に対応する TimeRecord を取得
        $timeRecords = TimeRecord::whereIn(
            'attendance_id',$records->pluck('id'))
            ->get();

        return view('attendance.list', compact('records', 'timeRecords','month'));
    }

    // 勤怠詳細ページ
    public function detail($id)
    {
        $record = AttendanceRecord::with('request', 'timeRecords')
            ->findOrFail($id);

        $user = Auth::user();

        return view('attendance.detail', compact('record','user'));
    }

    // 管理者------------------------------------------------------------
    // 管理者用勤怠一覧ページ
    public function adminList(Request $request)
    {
        // 表示したい日付
        $day = Carbon::parse($request->input('day', now()->format('Y-m-d')));

        $records = AttendanceRecord::with(['timeRecords','user'])
            ->whereDate('date', $day)
            ->orderBy('date')
            ->get();

        return view('admin.list', compact('records','day'));
    }

    // 管理者勤怠詳細ページ
    public function adminDetail($id)
    {
        $record = AttendanceRecord::with(['timeRecords','user'])
            ->findOrFail($id);

        return view('admin.detail', compact('record'));
    }

    // 承認処理
    public function approve($requestId)
    {
        $requestModel = AttendanceRequest::findOrFail($requestId);

        // 勤怠レコードを更新
        $attendance = $requestModel->attendance;
        $attendance->update($requestModel->after_data);

        // 承認情報を更新
        $requestModel->update([
            'approval_status' => 'approved',
            'approved_by'     => auth()->id(),
            'approved_at'     => now(),
        ]);

        return redirect()->back()->with('success', '申請を承認しました');
    }

    // スタッフ一覧ページ
    public function staffList()
    {
        $users = User::get();

        return view('admin.staff_list', compact('users'));
    }

    // スタッフ別勤怠一覧ページ
    public function staffAttendance($id, Request $request)
    {
        $user = User::find($id);

        // 表示したい年月（例：2026-05）
        $month = Carbon::parse($request->input('month', now()->format('Y-m')));

        // 月初と月末を求める
        $start = $month->copy()->startOfMonth();
        $end   = $month->copy()->endOfMonth();

        $records = AttendanceRecord::where('user_id',$id)
            ->whereBetween('date', [$start, $end])
            ->orderBy('date') //日付順に並べる
            ->get();

        // 各 AttendanceRecord に対応する TimeRecord を取得
        $timeRecords = TimeRecord::whereIn(
            'attendance_id',$records->pluck('id'))
            ->get();

        return view('admin.staff_attendance', compact('records','user','month','timeRecords'));
    }
}
