@extends('layouts.app')
@section('title', '申請承認画面')
@section('css')
<link rel="stylesheet" href="{{ asset('css/admin/detail.css') }}">
@endsection

@section('content')
<div class="contents">
    <!-- タイトル -->
    <h1 class="title">勤怠詳細</h1>

    <div class="detail">
        @php
            // after_data に値があればそれを使う
            // 無ければ TimeRecord の timestamp を H:i に整形して使う
            $workStart = $after['work_start']
                ?? optional($record->timeRecords->where('type', 'work_start')->first())->timestamp;

            $workEnd = $after['work_end']
                ?? optional($record->timeRecords->where('type', 'work_end')->first())->timestamp;

            $breakStart1 = $after['break_start1']
                ?? optional($record->timeRecords->where('type', 'break_start1')->first())->timestamp;

            $breakEnd1 = $after['break_end1']
                ?? optional($record->timeRecords->where('type', 'break_end1')->first())->timestamp;

            $breakStart2 = $after['break_start2']
                ?? optional($record->timeRecords->where('type', 'break_start2')->first())->timestamp;

            $breakEnd2 = $after['break_end2']
                ?? optional($record->timeRecords->where('type', 'break_end2')->first())->timestamp;
        @endphp

        {{-- エラーメッセージ --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 修正フォーム --}}
        <form action="{{ route('request.approve',  ['attendance_correct_request_id' => $request->id]) }}" method="POST">
            @csrf
            @method('PUT')

            <table class="table table-borderless">
                <tr>
                    <th style="width: 20%">名前</th>
                    <td>
                        <div class="name">
                            {{ $request->user->name }}
                        </div>
                    </td>
                </tr>

                <tr>
                    <th>日付</th>
                    <td>
                        <span class="date">{{ \Carbon\Carbon::parse($request->attendanceRecord->date)->format('Y年') }}</span>
                        <span class="date">{{ \Carbon\Carbon::parse($request->attendanceRecord->date)->format('n月j日') }}</span>
                    </td>
                </tr>

                    <tr>
                        <th>出勤・退勤</th>
                        <td>
                            <input type="time" name="work_start" class="form-control"
                                value= "{{ $workStart ? \Carbon\Carbon::parse($workStart)->format('H:i') : '' }}" readonly>
                            <span>~</span>
                            <input type="time" name="work_end" class="form-control"
                                value= "{{ $workEnd ? \Carbon\Carbon::parse($workEnd)->format('H:i') : '' }}" readonly>
                        </td>
                    </tr>

                    <tr>
                        <th>休憩</th>
                        <td>
                            <input type="time" name="break_start1" class="form-control"
                                value="{{ $breakStart1 ? \Carbon\Carbon::parse($breakStart1)->format('H:i') : '' }}" readonly>
                            <span>~</span>
                            <input type="time" name="break_end1" class="form-control"
                                value="{{ $breakEnd1 ? \Carbon\Carbon::parse($breakEnd1)->format('H:i') : '' }}" readonly>
                        </td>
                    </tr>

                    <tr>
                        <th>休憩2</th>
                        <td>
                            <input type="time" name="break_start2" class="form-control"
                                value="{{ $breakStart2 ? \Carbon\Carbon::parse($breakStart2)->format('H:i') : '' }}" readonly>
                            <span>~</span>
                            <input type="time" name="break_end2" class="form-control"
                                value="{{ $breakEnd2 ? \Carbon\Carbon::parse($breakEnd2)->format('H:i') : '' }}" readonly>
                        </td>
                    </tr>

                    <tr>
                        <th>備考</th>
                        <td>
                            <textarea name="note" class="form-control" readonly>
                                {{ $after['note'] ?? $record->note }}
                            </textarea>
                        </td>
                    </tr>
            </table>

            @if ($request->approval_status === 'pending')
                <button type="submit" class="btn btn-primary mt-3">承認</button>
            @else
                <button class="btn btn-primary mt-3" disabled>承認済み</button>
            @endif
        </form>
    </div>

@endsection
