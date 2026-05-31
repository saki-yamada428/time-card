<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\AttendanceRecord;
use App\Models\TimeRecord;
// 勤怠修正リクエストモデルとHTTP/Requestと被らないように命名
use App\Models\Request as AttendanceRequest;

class RequestController extends Controller
{
    // 申請一覧画面
    public function list(Request $request)
    {
        // $user = User::all();
        $user = auth()->user();

        // 現在のタブ（デフォルトは pending）
        $tab = $request->query('tab', 'pending');

        // // 承認待ち
        // if ($tab === 'pending') {
        //     $requests = AttendanceRequest:: //where('user_id', $user->id)
        //         where('approval_status', 'pending')
        //         ->with(['attendanceRecord', 'user'])
        //         ->get()
        //         ->sortBy('attendanceRecord.date');
        // }

        // // 承認済み
        // if ($tab === 'approved') {
        //     $requests = AttendanceRequest:: //where('user_id', $user->id)
        //         where('approval_status', 'approved')
        //         ->with(['attendanceRecord', 'user'])
        //         ->get()
        //         ->sortBy('attendanceRecord.date');
        // }

        // ベースクエリ
        $query = AttendanceRequest::with(['attendanceRecord', 'user'])
            ->where('approval_status', $tab);

        // 一般ユーザーの場合は自分の申請だけ
        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        // データ取得
        $requests = $query->get()
            ->sortBy('attendanceRecord.date');

        return view('request.list', compact('requests', 'tab'));
    }

    // 修正申請ボタン
    public function update(Request $request, $attendanceId)
    {
        // バリデーション
        $validated = $request->validate([
            'after_data' => 'required|array', // 修正後データ（配列で受け取る）
        ]);

        // 対象の勤怠レコード
        $attendance = AttendanceRecord::findOrFail($attendanceId);

        // 修正前データを JSON 化
        $beforeData = [
            'work_start'  => $attendance->work_start,
            'work_end'    => $attendance->work_end,
            'break_start1' => $attendance->break_start1,
            'break_end1'   => $attendance->break_end1,
            'break_start2' => $attendance->break_start2,
            'break_end2'   => $attendance->break_end2,
            'note'        => $attendance->note,
        ];

        // 修正申請を作成
        $requestModel = AttendanceRequest::updateOrCreate(
            ['attendance_id' => $attendance->id], // ← これで1件に固定
            [
                'user_id'         => $attendance->user_id,
                'before_data'     => $beforeData,
                'after_data'      => $validated['after_data'],
                'approval_status' => 'pending',
                'approved_by'     => null,
                'approved_at'     => null,
            ]
        );

        return redirect()->route('request.list');
    }

    // 申請承認画面
    public function showApprove($attendance_correct_request_id)
    {
        $request = AttendanceRequest::with(['attendanceRecord','user'])
            ->findOrFail($attendance_correct_request_id);

        $record = AttendanceRecord::with('timeRecords')
            ->findOrFail($attendance_correct_request_id);

        $after = $request->after_data;

        return view('request.approve', compact('request','record','after'));
    }

    // 申請承認ボタン
    public function approve(Request $request,$attendance_correct_request_id)
    {
        $attendanceRequest = AttendanceRequest::findOrFail($attendance_correct_request_id);

        // ① after_data を作成（フォームから受け取る）
        $after = [
            'work_start' => $request->work_start,
            'work_end'   => $request->work_end,
            'break_start1' => $request->break_start1,
            'break_end1' => $request->break_end1,
            'break_start2' => $request->break_start2,
            'break_end2' => $request->break_end2,
            'note' => $request->note,
        ];

        // ② after_data を保存
        $attendanceRequest->after_data = $after;

        // ③ 承認ステータスを更新
        $attendanceRequest->approval_status = 'approved';
        $attendanceRequest->approved_by = auth()->id();
        $attendanceRequest->approved_at = now();
        $attendanceRequest->save();

        // ④ AttendanceRecord を取得
        $attendance = $attendanceRequest->attendanceRecord;

        // ⑤ TimeRecord を更新
        $this->updateTimeRecord($attendance, 'work_start', $after['work_start']);
        $this->updateTimeRecord($attendance, 'work_end',   $after['work_end']);

        // 休憩1
        $this->updateTimeRecord($attendance, 'break_start1', $after['break_start1']);
        $this->updateTimeRecord($attendance, 'break_end1',   $after['break_end1']);

        // 休憩2
        $this->updateTimeRecord($attendance, 'break_start2', $after['break_start2']);
        $this->updateTimeRecord($attendance, 'break_end2',   $after['break_end2']);

        // 備考
        // $this->updateTimeRecord($attendance, 'note', $after['note']);

        return redirect()->back()->with('success', '承認し、勤怠データを更新しました。');
    }

    private function updateTimeRecord($attendance, $type, $newTime)
    {
        if (!$newTime) return;

        // attendance_id と type の両方で検索
        $record = TimeRecord::where('attendance_id', $attendance->id)
            ->where('type', $type)
            ->first();

        if ($record) {
            // 既存レコードを更新
            $record->timestamp = $attendance->date . ' ' . $newTime;
            $record->save();
        } else {
            // 存在しない場合のみ新規作成
            TimeRecord::create([
                'attendance_id' => $attendance->id,
                'type' => $type,
                'timestamp' => $attendance->date . ' ' . $newTime,
            ]);
        }
    }

}
