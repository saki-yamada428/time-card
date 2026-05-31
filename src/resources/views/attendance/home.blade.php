@extends('layouts.app')
@section('title', '打刻画面')
@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance/home.css') }}">
@endsection

@section('content')
<div class="contents">
    {{ auth()->check() ? 'ログイン中' : '未ログイン' }}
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
        <form action="{{ route('attendance.store') }}" method="POST">
        @csrf
            <!-- 出勤前 -->
            @if ($status === 'not_worked')
                <button class="button-work" type="submit" name="type" value="work_start">出勤</button>
            @endif

            <!-- 出勤後（休憩前) -->
            @if ($status === 'working')
                <button class="button-work" type="submit" name="type" value="work_end">退勤</button>
                <button class="button-break" type="submit" name="type" value="break_start1">休憩入</button>
            @endif

            <!-- 休憩1回目中  -->
            @if ($status === 'on_break1')
                <button class="button-break" type="submit" name="type" value="break_end1">休憩戻</button>
            @endif

            <!-- 休憩1回目終了後（2回目まだ） -->
            @if ($status === 'after_break1')
                <button class="button-work" type="submit" name="type" value="work_end">退勤</button>
                <button class="button-break" type="submit" name="type" value="break_start2">休憩入</button>
            @endif

            <!-- 休憩2回目中 -->
            @if ($status === 'on_break2')
                <button class="button-break" type="submit" name="type" value="break_end2">休憩戻</button>
            @endif

            <!-- 休憩2回目終了後 → 退勤のみ -->
            @if ($status === 'working_after_break2')
                <button class="button-work" type="submit" name="type" value="work_end">退勤</button>
            @endif

            <!-- 退勤済 -->
            @if ($status === 'finished')
                <div class="see-you">
                    <p class="see-you_text">お疲れ様でした。</p>
                </div>
            @endif
        </form>
    </div>

</div>

@endsection
