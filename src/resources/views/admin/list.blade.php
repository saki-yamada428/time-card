@extends('layouts.app')
@section('title', '管理者勤怠一覧画面')
@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/list.css') }}">
@endsection

@section('content')
<div class="contents">
    <!-- タイトル -->
    <h1 class="title">勤怠一覧</h1>

    <!-- 表示月 -->
    <div class="month-nav">
        <div class="prev-month">
            <a href="{{ route('admin.attendance.list',
                ['day' => \Carbon\Carbon::parse($day)
                ->subDay()->format('Y-m-d')]) }}">
                <div class="arrow-prev"></div>
                前日
            </a>        </div>

        <div class="current-month">
            <span class="icon">📅</span>
            <form method="GET" action="{{ route('admin.attendance.list') }}" class="d-inline">
                <label for="day" style="display: flex; align-items: center; gap: 8px;">
                    <!-- <span style="font-size: 20px;">📅</span> -->
                    <input type="date" id="day" name="day"
                        value="{{ $day->format('Y-m-d') }}"
                        class="form-control"
                        style="width: 160px;"
                        onchange="this.form.submit()">
                </label>
            </form>
            <span>{{ $day->format('Y/m/d') }}</span>
        </div>

        <div class="next-month">
            <a href="{{ route('admin.attendance.list',
                ['day' => \Carbon\Carbon::parse($day)
                ->addDay()->format('Y-m-d')]) }}">
                翌日
                <div class="arrow-next"></div>
            </a>
        </div>
    </div>

    <!-- 勤怠リスト -->
    <div class="attendance-list">
        <table class="attendance-table">
            <thead>
                <tr>
                    <th>名前</th>
                    <th>出勤</th>
                    <th>退勤</th>
                    <th>休憩</th>
                    <th>合計</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $record)
                    @php
                        $workStart = $record->timeRecords->firstWhere('type', 'work_start');
                        $workEnd   = $record->timeRecords->firstWhere('type', 'work_end');

                        // 休憩合計（分）
                        $breakMinutes = 0;

                        // 休憩1
                        $breakStart1 = $record->timeRecords->firstWhere('type', 'break_start1');
                        $breakEnd1   = $record->timeRecords->firstWhere('type', 'break_end1');

                        if ($breakStart1 && $breakEnd1) {
                            $breakMinutes += \Carbon\Carbon::parse($breakStart1->timestamp)
                                ->diffInMinutes(\Carbon\Carbon::parse($breakEnd1->timestamp));
                        }

                        // 休憩2
                        $breakStart2 = $record->timeRecords->firstWhere('type', 'break_start2');
                        $breakEnd2   = $record->timeRecords->firstWhere('type', 'break_end2');

                        if ($breakStart2 && $breakEnd2) {
                            $breakMinutes += \Carbon\Carbon::parse($breakStart2->timestamp)
                                ->diffInMinutes(\Carbon\Carbon::parse($breakEnd2->timestamp));
                        }

                        // 休憩時間の表示用
                        $breakHours = floor($breakMinutes / 60);
                        $breakMins  = $breakMinutes % 60;
                        $breakTime  = sprintf('%d:%02d', $breakHours, $breakMins);

                        // 実働時間
                        if ($workStart && $workEnd) {
                            $workMinutes = \Carbon\Carbon::parse($workStart->timestamp)
                                ->diffInMinutes(\Carbon\Carbon::parse($workEnd->timestamp));

                            $actualMinutes = $workMinutes - $breakMinutes;
                            $actualHours   = floor($actualMinutes / 60);
                            $actualMins    = $actualMinutes % 60;
                            $actualTime    = sprintf('%d:%02d', $actualHours, $actualMins);
                        }
                    @endphp

                    <tr>
                        <!-- 名前 -->
                        <td>{{ $record->user->name }}</td>

                        <!-- 出勤 -->
                        <td>
                            {{ $workStart ? \Carbon\Carbon::parse($workStart->timestamp)
                            ->format('H:i') : '' }}
                        </td>

                        <!-- 退勤 -->
                        <td>
                            {{ $workEnd ? \Carbon\Carbon::parse($workEnd->timestamp)
                            ->format('H:i') : '' }}
                        </td>

                        <!-- 休憩 -->
                        <td>{{ $breakTime }}</td>

                        <!-- 合計 -->
                        <td>{{ $actualTime }}</td>

                        <!-- 詳細 -->
                        <td><a href="{{ route('admin.attendance.detail', $record->id) }}">詳細</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>


</div>

@endsection
