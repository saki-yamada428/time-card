@extends('layouts.app')
@section('title', '勤怠一覧画面')
@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance/list.css') }}">
@endsection

@section('content')
<div class="contents">
    <!-- タイトル -->
    <h1 class="title">勤怠一覧</h1>

    <!-- 表示月 -->
    <div class="month-nav">
        <div class="prev-month">
            <div class="arrow-prev"></div>
            <button class="prev">前月</button>
        </div>

        <div class="current-month">
            <span class="icon">📅</span>
            <span>{{ now()->format('Y/m') }}</span>
        </div>

        <div class="next-month">
            <button class="next">翌月</button>
            <div class="arrow-next"></div>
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
                <tr>
                    <td>{{ \Carbon\Carbon::parse($record->date)->format('m/d(D)') }}</td>
                    <td>{{ $start ? \Carbon\Carbon::parse($start)->format('H:i') : '' }}</td>
                    <td>{{ $end ? \Carbon\Carbon::parse($end)->format('H:i') : '' }}</td>
                    <td>{{ $break }}</td>
                    <td>{{ $total ? $total . ':00' : '' }}</td>
                    <!-- <td><a href="{{ route('attendance.show', $record->id) }}">詳細</a></td> -->
                </tr>
            @endforeach
        </tbody>
    </table>
</div>


</div>

@endsection
