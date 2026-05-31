@extends('layouts.app')
@section('title', '勤怠一覧画面')
@section('css')
<link rel="stylesheet" href="{{ asset('css/attendance/list.css') }}">
@endsection

@section('content')
<div class="contents">
    <!-- タイトル -->
    <h1 class="title">スタッフ一覧</h1>

    <!-- 従業員リスト -->
    <div class="attendance-list">

        <table class="attendance-table">
            <thead>
                <tr>
                    <th>名前</th>
                    <th>メールアドレス</th>
                    <th>月次勤怠</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <!-- 名前 -->
                        <td>{{ $user->name }}</td>

                        <!-- メールアドレス -->
                        <td>
                            {{ $user->email }}
                        </td>

                        <!-- 詳細 -->
                        <td><a href="{{ route('admin.staff.attendance', $user->id) }}">詳細</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>


</div>
@endsection
