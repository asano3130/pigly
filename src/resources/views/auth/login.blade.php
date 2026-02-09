@extends('layouts.guest')


@section('css')
<link rel="stylesheet" href="{{ asset('css/auth/login.css') }}">
@endsection

@section('content')

<div class="wrapper">

    <div class="card">

        <h1 class="logo">PiGLy</h1>
        <p class="title">ログイン</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- メール --}}
            <div class="form-group">
                <label>メールアドレス</label>
                <input type="email" name="email" value="{{ old('email') }}">
                @error('email')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            {{-- パスワード --}}
            <div class="form-group">
                <label>パスワード</label>
                <input type="password" name="password">
                @error('password')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button class="submit-btn">ログイン</button>

        </form>

        <a href="{{ route('register') }}" class="link">
            アカウント作成はこちら
        </a>

    </div>

</div>

@endsection