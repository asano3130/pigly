@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/goals/edit.css') }}">
@endsection

@section('content')

<div class="goal-container">

    <div class="goal-card">

        <h2 class="title">目標体重設定</h2>

        <form action="{{ route('goals.update') }}" method="POST">
            @csrf
            @method('PUT')

            {{-- 入力欄 --}}
            <div class="input-group">

                <input
                    type="text"
                    name="target_weight"
                    value="{{ old('target_weight', $target->target_weight ?? '') }}"
                    class="weight-input"
                    placeholder="45.0">

                <span class="unit">kg</span>

            </div>

            @error('target_weight')
            <p class="error">{{ $message }}</p>
            @enderror


            {{-- ボタン --}}
            <div class="btn-area">

                <a href="{{ route('weights.index') }}" class="btn back">
                    戻る
                </a>

                <button type="submit" class="btn update">
                    更新
                </button>

            </div>

        </form>

    </div>

</div>

@endsection