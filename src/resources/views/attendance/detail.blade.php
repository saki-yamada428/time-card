@extends('layouts.app')
@section('title', '勤怠詳細画面')
@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance/detail.css') }}">
@endsection

@section('content')
<div class="contents">
    <!-- タイトル -->
    <h1 class="title">勤怠詳細</h1>

    <div class="detail">
        @php
            // after_data に値があればそれを使う
            // 無ければ TimeRecord の timestamp を H:i に整形して使う
            $workStart = $record->request->after_data['work_start']
                ?? optional($record->timeRecords->where('type', 'work_start')->first())->timestamp;

            $workEnd = $record->request->after_data['work_end']
                ?? optional($record->timeRecords->where('type', 'work_end')->first())->timestamp;

            $breakStart1 = $record->request->after_data['break_start1']
                ?? optional($record->timeRecords->where('type', 'break_start1')->first())->timestamp;

            $breakEnd1 = $record->request->after_data['break_end1']
                ?? optional($record->timeRecords->where('type', 'break_end1')->first())->timestamp;

            $breakStart2 = $record->request->after_data['break_start2']
                ?? optional($record->timeRecords->where('type', 'break_start2')->first())->timestamp;

            $breakEnd2 = $record->request->after_data['break_end2']
                ?? optional($record->timeRecords->where('type', 'break_end2')->first())->timestamp;

            $isLocked = $record->request && $record->request->approval_status === 'pending'; // 申請中の場合 true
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
        <form action="{{ route('attendance.update', $record->id) }}" method="POST">
            @csrf
            @method('PUT')

            <table class="table table-borderless">
                <tr>
                    <th style="width: 20%">名前</th>

                    <td>
                        <div class="name">
                            {{ $record->user->name }}
                        </div>
                    </td>

                </tr>

                <tr>
                    <th>日付</th>
                    <td>
                        <span class="date">{{ \Carbon\Carbon::parse($record->date)->format('Y年') }}</span>
                        <span class="date">{{ \Carbon\Carbon::parse($record->date)->format('n月j日') }}</span>
                    </td>
                </tr>

                <tr>
                    <th>出勤・退勤</th>
                    <td>
                        <input type="time" name="after_data[work_start]" class="form-control"
                            value="{{ $workStart ? \Carbon\Carbon::parse($workStart)->format('H:i') : '' }}"
                            @if($isLocked) disabled @endif>
                        <span>~</span>
                        <input type="time" name="after_data[work_end]" class="form-control"
                            value="{{ $workEnd ? \Carbon\Carbon::parse($workEnd)->format('H:i') : '' }}"
                            @if($isLocked) disabled @endif>
                    </td>
                </tr>

                <tr>
                    <th>休憩</th>
                    <td>
                        <input type="time" name="after_data[break_start1]" class="form-control"
                            value="{{ $breakStart1 ? \Carbon\Carbon::parse($breakStart1)->format('H:i') : '' }}"
                            @if($isLocked) disabled @endif>
                        <span>~</span>
                        <input type="time" name="after_data[break_end1]" class="form-control"
                            value="{{ $breakEnd1 ? \Carbon\Carbon::parse($breakEnd1)->format('H:i') : '' }}"
                            @if($isLocked) disabled @endif>
                    </td>
                </tr>

                <tr>
                    <th>休憩2</th>
                    <td>
                        <input type="time" name="after_data[break_start2]" class="form-control"
                            value="{{ $breakStart2 ? \Carbon\Carbon::parse($breakStart2)->format('H:i') : '' }}"
                            @if($isLocked) disabled @endif>
                        <span>~</span>
                        <input type="time" name="after_data[break_end2]" class="form-control"
                            value="{{ $breakEnd2 ? \Carbon\Carbon::parse($breakEnd2)->format('H:i') : '' }}"
                            @if($isLocked) disabled @endif>
                    </td>
                </tr>

                <tr>
                    <th>備考</th>
                    <td>
                        <textarea name="after_data[note]" class="form-control" @if($isLocked) disabled @endif>
                            {{ $record->request->after_data['note'] ?? $record->note }}
                        </textarea>
                    </td>
                </tr>
            </table>
            @if($isLocked)
                <div class="pending">*承認待ちのため修正はできません</div>
            @else
                <button type="submit" class="btn btn-primary mt-3">修正</button>
            @endif
        </form>
    </div>
@endsection
