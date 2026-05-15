@extends('layouts.app')
@section('title', '打刻画面')
@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance/index.css') }}">
@endsection

@section('content')
<div class="contents">
    <!-- 勤務状態 -->
    <div class="status">
        <p class="status-text">勤務外</p>
    </div>

    <!-- 日付 -->
    @php
        $weekdays = ['日', '月', '火', '水', '木', '金', '土'];
    @endphp
    <div class="date">
        <p class="date-text">
            {{ now()->format('Y年m月d日') }}
            ({{ $weekdays[now()->format('w')] }})
        </p>
    </div>

    <!-- 時間 -->
    <div class="time">
        <p class="time-text">{{ now()->format('H:i') }}</p>
    </div>

    <!-- ボタン -->
    <div class="button">
        <button class="button-work" type="submit">出勤</button>
        <button class="button-work" type="submit">退勤</button>
        <button class="button-break" type="submit">休憩入</button>
        <button class="button-break" type="submit">休憩戻</button>
    </div>

    <div class="see-you">
        <p class="see-you_text">お疲れ様でした。</p>
    </div>
</div>

<!-- 今日のAttendanceレコード取得 -->
<!-- $attendance = AttendanceRecord::where('user_id', auth()->id())
    ->where('date', today())
    ->first(); -->

<!-- 今日のTimeレコードを取得 -->
<!-- $records = $attendance?->timeRecords()->orderBy('timestamp')->get(); -->

<!-- 出勤前（今日のレコードなし-->
<!-- if (!$attendance) {
    $state = 'before_work';
} -->

<!-- 出勤済み（work_start がある） -->
<!-- if ($records->contains('type', 'work_start') &&
    !$records->contains('type', 'work_end')) {
    $state = 'working';
} -->

<!-- 休憩中（break_start があるが break_end がない） -->
<!-- $last = $records->last(); -->

<!-- if ($last->type === 'break_start') {
    $state = 'on_break';
} -->

<!-- 退勤済み（work_end がある） -->
<!-- if ($records->contains('type', 'work_end')) {
    $state = 'after_work';
} -->

@endsection
