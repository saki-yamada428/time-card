@extends('layouts.app')
@section('title', '勤怠一覧画面')
@section('css')
<link rel="stylesheet" href="{{ asset('css/request/list.css') }}">
@endsection

@section('content')
<div class="contents">
    <!-- タイトル -->
    <h1 class="title">勤怠一覧</h1>

    <!-- タブ -->
    <div class="tab">
        <div class="tab__button">
            <a href="{{ route('request.list', ['tab' => 'pending']) }}"
                class="tab__button-submit {{ $tab === 'pending' ? 'active' : '' }}">
                承認待ち
            </a>
            <a href="{{ route('request.list', ['tab' => 'approved']) }}"
                class="tab__button-submit {{ $tab === 'approved' ? 'active' : '' }}">
                承認済み
            </a>
        </div>
    </div>

    <div class="request-list">
        <table class="table">
            <thead>
                <tr>
                    <th>状態</th>
                    <th>名前</th>
                    <th>対象日時</th>
                    <th>申請理由</th>
                    <th>申請日時</th>
                    <th>詳細</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($requests as $request)
                <tr>
                    <td>
                        {{ $request->approval_status === 'pending' ? '承認待ち' : '承認済み' }}
                    </td>

                    <td>{{ $request->user->name }}</td>

                    <td>{{ $request->attendanceRecord->date }}</td>

                    <td>{{ $request->attendanceRecord->note }}</td>

                    <td>{{ $request->created_at }}</td>

                    <td>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('show.request.approve', $request->id) }}">詳細</a>
                        @else
                            <a href="{{ route('attendance.detail', $request->attendanceRecord->id) }}">詳細</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
