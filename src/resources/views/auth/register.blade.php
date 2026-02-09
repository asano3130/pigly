@extends('layouts.guest')

@section('css')
<link rel="stylesheet" href="{{ asset('css/auth/register.css') }}">
@endsection

@section('content')

<div class="register-wrapper">

    <div class="card">

        <h1 class="logo">PiGLy</h1>
        <h2 class="title">新規会員登録</h2>
        <p class="step">STEP1 アカウント情報の登録</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- 名前 --}}
            <div class="form-group">
                <label>お名前</label>
                <input type="text" name="name" value="{{ old('name') }}">
                @error('name')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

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

            <button class="submit-btn">
                次に進む
            </button>
        </form>

        <a href="{{ route('login') }}" class="login-link">
            ログインはこちら
        </a>

    </div>
</div>

@endsection