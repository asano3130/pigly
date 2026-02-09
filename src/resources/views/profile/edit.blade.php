@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/profile/edit.css') }}">

<div class="edit-card">

    <h2>Weight Log</h2>

    {{-- 更新フォーム --}}
    <form method="POST" action="{{ route('weights.update',$weightLog) }}">
        @csrf
        @method('PUT')

        {{-- 日付 --}}
        <label>日付</label>
        <input type="date" name="date" value="{{ old('date',$weightLog->date->format('Y-m-d')) }}">
        @error('date') <p class="error">{{ $message }}</p> @enderror


        {{-- 体重 --}}
        <label>体重</label>
        <div class="row">
            <input type="number" step="0.1" name="weight" value="{{ old('weight',$weightLog->weight) }}">
            <span>kg</span>
        </div>
        @error('weight') <p class="error">{{ $message }}</p> @enderror


        {{-- カロリー --}}
        <label>摂取カロリー</label>
        <div class="row">
            <input type="number" name="calories" value="{{ old('calories',$weightLog->calories) }}">
            <span>cal</span>
        </div>
        @error('calories') <p class="error">{{ $message }}</p> @enderror


        {{-- 運動時間 --}}
        <label>運動時間</label>
        <input type="time" name="exercise_time" value="{{ old('exercise_time',$weightLog->exercise_time) }}">
        @error('exercise_time') <p class="error">{{ $message }}</p> @enderror


        {{-- 運動内容 --}}
        <label>運動内容</label>
        <textarea name="exercise_content">{{ old('exercise_content',$weightLog->exercise_content) }}</textarea>
        @error('exercise_content') <p class="error">{{ $message }}</p> @enderror


        {{-- ボタン --}}
        <div class="buttons">

            <a href="{{ route('weights.index') }}" class="back-btn">戻る</a>

            <button class="update-btn">更新</button>

        </div>
    </form>


    {{-- 削除 --}}
    <form method="POST" action="{{ route('weights.destroy',$weightLog) }}">
        @csrf
        @method('DELETE')
        <button class="delete-btn">🗑</button>
    </form>

</div>

@endsection