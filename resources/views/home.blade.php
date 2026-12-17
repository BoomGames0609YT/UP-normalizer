@extends('layouts.app')

@section('title', 'UP Normalizer — Главная')

@section('styles')
<style>
    .hero { text-align: center; padding: 60px 0 40px; }
    .hero h1 { font-size: 48px; margin-bottom: 20px; }
    .hero p { color: var(--muted); font-size: 18px; max-width: 600px; margin: 0 auto 30px; line-height: 1.6; }
    .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin: 40px 0; }
    .feature-icon { font-size: 32px; margin-bottom: 12px; }
    .feature h3 { color: var(--cyan); margin-bottom: 8px; font-size: 16px; }
    .feature p { color: var(--muted); font-size: 14px; line-height: 1.5; }
    .stack { margin: 40px 0; }
    .stack h2 { text-align: center; margin-bottom: 20px; }
    .stack-grid { display: flex; flex-wrap: wrap; gap: 12px; justify-content: center; }
    .stack-item {
        padding: 10px 20px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 20px;
        font-size: 14px;
        color: var(--text);
        transition: all 0.25s;
    }
    .stack-item:hover { border-color: var(--cyan); color: var(--cyan); transform: translateY(-2px); }
    .cta { text-align: center; margin: 50px 0 20px; }
</style>
@endsection

@section('content')
<div class="hero fade-in">
    <h1>UP Normalizer</h1>
    <p>Сервис нормализации данных через DaData API. Приводит адреса, ФИО, email, организации и банковские реквизиты к каноническому виду с кэшированием и мониторингом.</p>
    <a href="{{ route('normalize.form') }}" class="btn">Перейти к нормализатору</a>
</div>

<div class="features">
    <div class="card feature fade-in">
        <div class="feature-icon">⚡</div>
        <h3>Кэширование с TTL</h3>
        <p>Повторные запросы отдаются из кэша за 10 минут, экономя квоту DaData. Зелёный бейдж показывает попадание в кэш.</p>
    </div>
    <div class="card feature fade-in">
        <div class="feature-icon">🛡️</div>
        <h3>Отказоустойчивость</h3>
        <p>Таймауты на каждый запрос, повторные попытки при 429, graceful degradation при недоступности API.</p>
    </div>
    <div class="card feature fade-in">
        <div class="feature-icon">📊</div>
        <h3>Мониторинг</h3>
        <p>Health-check endpoint, статистика запросов, история нормализаций — всё под контролем.</p>
    </div>
</div>

<div class="stack fade-in">
    <h2>Стек технологий</h2>
    <div class="stack-grid">
        <span class="stack-item">Laravel 13</span>
        <span class="stack-item">PHP 8.4</span>
        <span class="stack-item">MySQL 8</span>
        <span class="stack-item">Redis</span>
        <span class="stack-item">Docker</span>
        <span class="stack-item">Nginx</span>
        <span class="stack-item">DaData API</span>
        <span class="stack-item">Blade</span>
    </div>
</div>

<div class="cta fade-in">
    <a href="https://github.com/BoomGames0609YT/UP-normalizer" target="_blank" class="btn">Исходный код на GitHub</a>
</div>
@endsection