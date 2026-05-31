@extends('layouts.app')
@section('title', 'スタッフ別勤怠画面')
@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance/list.css') }}">
@endsection

@section('content')
<div class="contents">
    <!-- タイトル -->
    <h1 class="title">{{ $user->name }}さんの勤怠</h1>

    <!-- 表示月 -->
    <div class="month-nav">
        <div class="prev-month">
            <a href="{{ route('admin.staff.attendance',[
                'id' => $user->id,
                'month' => \Carbon\Carbon::parse($month)
                ->subMonth()->format('Y-m')]) }}">
                <div class="arrow-prev"></div>
                前月
            </a>
        </div>

        <div class="current-month">
            <span class="icon">📅</span>
            <span>{{ $month->format('Y/m') }}</span>
        </div>

        <div class="next-month">
            <a href="{{ route('admin.staff.attendance',[
                'id' => $user->id,
                'month' => \Carbon\Carbon::parse($month)
                ->addMonth()->format('Y-m')]) }}">
                翌月
                <div class="arrow-next"></div>
            </a>
        </div>
    </div>

    <!-- 勤怠リスト -->
    <div class="attendance-list">

        <table class="attendance-table">
            <thead>
                <tr>
                    <th>日付</th>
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
                        <!-- 日付 -->
                        <td>{{ $record->date }}</td>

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
