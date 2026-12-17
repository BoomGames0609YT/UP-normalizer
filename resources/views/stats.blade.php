@extends('layouts.app')

@section('title', 'Статистика — UP Normalizer')

@section('styles')
<style>
    .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        padding: 30px;
        border-radius: 12px;
        text-align: center;
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        border-color: var(--cyan);
        box-shadow: 0 10px 30px rgba(100, 255, 218, 0.1);
    }
    .stat-label {
        color: var(--muted);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 12px;
    }
    .stat-value {
        font-size: 52px;
        font-weight: 700;
        color: var(--cyan);
        text-shadow: 0 0 25px rgba(100, 255, 218, 0.4);
    }
</style>
@endsection

@section('content')
<h1 style="text-align:center; margin-bottom:30px;">Статистика за сегодня</h1>

<div class="stat-grid">
    <div class="stat-card fade-in">
        <div class="stat-label">Всего запросов</div>
        <div class="stat-value">{{ $today->total_requests ?? 0 }}</div>
    </div>
    <div class="stat-card fade-in">
        <div class="stat-label">Попаданий в кэш</div>
        <div class="stat-value">{{ $today->cache_hits ?? 0 }}</div>
    </div>
    <div class="stat-card fade-in">
        <div class="stat-label">Обращений к DaData</div>
        <div class="stat-value">{{ $today->da_data_calls ?? 0 }}</div>
    </div>
</div>
@endsection