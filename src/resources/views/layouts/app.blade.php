<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PiGLy</title>
    <link rel="stylesheet" href="{{ asset( 'css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/common.css') }}" />
    @yield('css')
</head>

<body>

    <header class="header">
        {{-- 左：ロゴ --}}
        <h1 class="logo">
            <a href="{{ route('weights.index') }}">PiGLy</a>
        </h1>

        {{-- 右：ボタン --}}
        @auth
        <div class="nav-buttons">

            <a href="{{ route('goals.edit') }}" class="btn">
                ⚙ 目標体重設定
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn gray">
                    🚪 ログアウト
                </button>
            </form>

        </div>
        @endauth
    </header>


    <main>
        @yield('content')
    </main>

</body>

</html>