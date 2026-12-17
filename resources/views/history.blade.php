@extends('layouts.app')

@section('title', 'История — UP Normalizer')

@section('styles')
<style>
    .history-item {
        background: var(--surface);
        border: 1px solid var(--border);
        padding: 20px;
        margin-bottom: 14px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .history-item:hover {
        transform: translateX(6px);
        border-color: rgba(100, 255, 218, 0.4);
        box-shadow: 0 4px 20px rgba(100, 255, 218, 0.08);
    }
    .history-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
    .history-type {
        background: linear-gradient(135deg, var(--cyan), var(--purple));
        color: #0a0e1a;
        padding: 4px 14px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .history-time { color: var(--muted); font-size: 13px; }
    .history-input { color: var(--muted); margin-bottom: 10px; }
    .history-input strong { color: var(--text); }
    .history-output {
        background: rgba(10, 14, 26, 0.6);
        padding: 12px;
        border-radius: 8px;
        border-left: 4px solid #10b981;
        font-weight: 600;
        color: #10b981;
    }
    .status-error { border-left-color: #ef4444; color: #ef4444; }
    .empty { text-align: center; color: var(--muted); padding: 60px; font-size: 16px; }
</style>
@endsection

@section('content')
<h1 style="text-align:center; margin-bottom:30px;">История запросов</h1>

@if($requests->isEmpty())
    <div class="empty">История пуста. Сделайте первый запрос в нормализаторе.</div>
@else
    @foreach($requests as $req)
        <div class="history-item fade-in">
            <div class="history-header">
                <span class="history-type">{{ $req->request_type }}</span>
                <span class="history-time">{{ $req->created_at->format('d.m.Y H:i:s') }}</span>
            </div>
            <div class="history-input">Введено: <strong>{{ $req->raw_input }}</strong></div>
            @if($req->status === 'success')
                <div class="history-output">✓ Нормализовано</div>
            @else
                <div class="history-output status-error">✗ Ошибка нормализации</div>
            @endif
        </div>
    @endforeach
@endif
@endsection