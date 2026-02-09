@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/dashboard/index.css') }}">
@endsection

@section('content')


<div class="card">

    {{-- ===== 上部サマリー ===== --}}
    <div class="summary">

        <div class="box">
            <p>目標体重</p>
            <h2>{{ $targetWeight }} kg</h2>
        </div>

        <div class="box">
            <p>目標まで</p>
            <h2>{{ number_format($diff,1) }} kg</h2>
        </div>

        <div class="box">
            <p>最新体重</p>
            <h2>{{ $latestWeight }} kg</h2>
        </div>

    </div>



    {{-- ===== 検索 + 追加 ===== --}}
    <div class="toolbar">

        <form method="GET" class="search">
            <input type="date" name="from">
            〜
            <input type="date" name="to">
            <button>検索</button>

            @if(request('from'))
            <a href="{{ route('weights.index') }}">リセット</a>
            @endif
        </form>

        <button onclick="openModal()" class="add-btn">データ追加</button>
    </div>


    {{-- ===== テーブル ===== --}}
    <table>
        <thead>
            <tr>
                <th>日付</th>
                <th>体重</th>
                <th>摂取カロリー</th>
                <th>運動時間</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
            @foreach($logs as $log)
            <tr>
                <td>{{ $log->date->format('Y/m/d') }}</td>
                <td>{{ $log->weight }}kg</td>
                <td>{{ $log->calories }}cal</td>
                <td>{{ $log->exercise_time }}</td>
                <td>
                    <a href="{{ route('weights.edit', $log) }}">✏️</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination">

        {{-- 前へ --}}
        @if ($logs->onFirstPage())
            <span class="disabled"><< /span>
        @else
            <a href="{{ $logs->previousPageUrl() }}"><< /a>
        @endif

        @for ($i = 1; $i <= $logs->lastPage(); $i++)
            @if ($i == $logs->currentPage())
                <span class="active">{{ $i }}</span>
            @else
                <a href="{{ $logs->url($i) }}">{{ $i }}</a>
            @endif
        @endfor

        @if ($logs->hasMorePages())
            <a href="{{ $logs->nextPageUrl() }}">></a>
        @else
            <span class="disabled">></span>
        @endif

    </div>

</div>


{{-- ===== モーダル ===== --}}
<div id="modal" class="modal">

    <div class="modal-content">
        <form method="POST" action="{{ route('weights.store') }}">
            @csrf

            <h2 class="modal-title">Weight Logを追加</h2>

            {{-- 日付 --}}
            <div class="form-group">
                <label>日付 <span class="required">必須</span></label>
                <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}">
                @error('date')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            {{-- 体重 --}}
            <div class="form-group">
                <label>体重 <span class="required">必須</span></label>
                <input type="number" step="0.1" name="weight" placeholder="50.0"
                    value="{{ old('weight') }}">
                @error('weight')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            {{-- カロリー --}}
            <div class="form-group">
                <label>摂取カロリー <span class="required">必須</span></label>
                <input type="number" name="calories" placeholder="1200"
                    value="{{ old('calories') }}">
                @error('calories')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            {{-- 運動時間 --}}
            <div class="form-group">
                <label>運動時間 <span class="required">必須</span></label>
                <input type="time" name="exercise_time"
                    value="{{ old('exercise_time') }}">
                @error('exercise_time')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            {{-- 運動内容 --}}
            <div class="form-group">
                <label>運動内容</label>
                <textarea name="exercise_content" placeholder="運動内容を追加">{{ old('exercise_content') }}</textarea>
                @error('exercise_content')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            {{-- ボタン --}}
            <div class="modal-buttons">
                <button type="button" class="btn-back" onclick="closeModal()">戻る</button>
                <button type="submit" class="btn-submit">登録</button>
            </div>

        </form>
    </div>
</div>


<script>
    function openModal() {
        document.getElementById('modal').style.display = 'flex'
    }

    function closeModal() {
        const modal = document.getElementById('modal')
        const form = modal.querySelector('form')

        modal.style.display = 'none'
        form.reset()
    }
</script>

@if ($errors->any())
<script>
    openModal();
</script>
@endif

@endsection