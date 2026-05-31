<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/layouts/common.css') }}">
    @yield('css')
</head>

<body>
    <header class="header">
        <div class="header__inner">
            <div class="header-utilities">

                <a class="header__logo" href="/attendance">
                    <img src="{{ asset('png/COACHTECHヘッダーロゴ.png') }}" alt="logo" class="logo">
                </a>

                <nav>
                    <ul class="header-nav">
                        <div class="header-nav__right">
                            <!-- 一般ログイン-->
                                @if(session('login_type') === 'user')
                                    <!-- 勤怠ボタン -->
                                    <li class="header-nav__item">
                                        <a class="header-nav__link" href="{{ route('attendance.home') }}">勤怠</a>
                                    </li>

                                    <!-- 勤怠一覧ボタン -->
                                    <li class="header-nav__item">
                                        <a class="header-nav__link" href="{{ route('attendance.list') }}">勤怠一覧</a>
                                    </li>

                                    <!-- 申請ボタン -->
                                    <li class="header-nav__item">
                                        <a class="header-nav__link" href="{{ route('request.list') }}">申請</a>
                                    </li>

                                    <!-- ログアウトボタン -->
                                    <form method="POST" action="/logout">
                                        @csrf
                                        <button class="header-nav__button">ログアウト</button>
                                    </form>
                                @endif

                                @if(session('login_type') === 'admin')
                                    <!-- 管理者ログイン -->
                                    <!-- 勤怠一覧ボタン -->
                                    <li class="header-nav__item">
                                        <a class="header-nav__link" href="{{ route('admin.attendance.list') }}">勤怠一覧</a>
                                    </li>

                                    <!-- スタッフ一覧ボタン -->
                                    <li class="header-nav__item">
                                        <a class="header-nav__link" href="{{ route('admin.staff.list') }}">スタッフ一覧</a>
                                    </li>

                                    <!-- 申請一覧ボタン -->
                                    <li class="header-nav__item">
                                        <a class="header-nav__link" href="{{ route('request.list') }}">申請一覧</a>
                                    </li>

                                    <!-- ログアウトボタン -->
                                    <form method="POST" action="/logout">
                                        @csrf
                                        <button class="header-nav__button">ログアウト</button>
                                    </form>
                                @endif
                        </div>
                    </ul>
                </nav>
                <!-- {{--@endif--}} -->
            </div>
        </div>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>
