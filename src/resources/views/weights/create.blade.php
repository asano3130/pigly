@extends('layouts.guest')

@section('css')
<link rel="stylesheet" href="{{ asset('css/weights/create.css') }}">
@endsection

@section('content')

<div class="wrapper">

    <div class="card">

        <h1 class="logo">PiGLy</h1>
        <p class="subtitle">新規会員登録</p>
        <p class="step">STEP2 体重データの入力</p>

        <form method="POST" action="{{ route('weights.initial.store') }}">
            @csrf

            {{-- 現在体重 --}}
            <div class="form-group">
                <label>現在の体重</label>
                <div class="inline">
                    <input type="text" name="current_weight" value="{{ old('current_weight') }}">
                    <span>kg</span>
                </div>
                @error('current_weight')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            {{-- 目標体重 --}}
            <div class="form-group">
                <label>目標の体重</label>
                <div class="inline">
                    <input type="text" name="target_weight" value="{{ old('target_weight') }}">
                    <span>kg</span>
                </div>
                @error('target_weight')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button class="submit-btn">アカウント作成</button>

        </form>
    </div>

</div>

@endsection