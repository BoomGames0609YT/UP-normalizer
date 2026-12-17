@extends('layouts.app')

@section('title', 'Нормализатор — UP Normalizer')

@section('styles')
<style>
    .form-card { max-width: 700px; margin: 0 auto; }
    .form-group { margin-bottom: 24px; }
    label {
        display: block;
        margin-bottom: 8px;
        color: var(--cyan);
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    input, select {
        width: 100%;
        padding: 14px;
        background: rgba(10, 14, 26, 0.6);
        border: 2px solid var(--border);
        border-radius: 8px;
        color: var(--text);
        font-size: 16px;
        transition: all 0.3s ease;
    }
    input:focus, select:focus {
        outline: none;
        border-color: var(--cyan);
        box-shadow: 0 0 20px rgba(100, 255, 218, 0.2);
    }
    input::placeholder { color: var(--muted); }
    .submit-btn { width: 100%; text-align: center; }
    #result {
        margin-top: 24px;
        padding: 24px;
        background: rgba(10, 14, 26, 0.6);
        border-radius: 10px;
        border-left: 4px solid var(--cyan);
        display: none;
    }
    .result-value { font-size: 22px; font-weight: 700; color: var(--text); margin-bottom: 12px; }
    .badge {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }
    .badge-cache { background: #10b981; color: white; box-shadow: 0 0 12px rgba(16,185,129,0.4); }
    .badge-api { background: #f59e0b; color: #1f2937; }
    .badge-stale { background: #f97316; color: white; box-shadow: 0 0 12px rgba(249,115,22,0.4); }
    details { margin-top: 16px; }
    summary { cursor: pointer; color: var(--cyan); font-size: 14px; font-weight: 600; }
    summary:hover { color: var(--purple); }
    pre {
        background: rgba(0,0,0,0.4);
        padding: 14px;
        border-radius: 8px;
        overflow-x: auto;
        font-size: 13px;
        max-height: 350px;
        overflow-y: auto;
        border: 1px solid var(--border);
        color: var(--muted);
        margin-top: 10px;
    }
    .error { color: #ef4444; font-weight: 600; }
</style>
@endsection

@section('content')
<div class="card form-card fade-in">
    <h1 style="text-align:center; margin-bottom:30px;">Нормализатор данных</h1>

    <form id="normalizeForm">
        <div class="form-group">
            <label for="type">Тип данных</label>
            <select name="type" id="type" required>
                <option value="address">Адрес</option>
                <option value="party">Организация</option>
                <option value="fio">ФИО</option>
                <option value="email">Email</option>
                <option value="bank">Банк (БИК)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="query">Введите данные</label>
            <input type="text" name="query" id="query" placeholder="мск ул ленина 5" required>
        </div>

        <button type="submit" class="btn submit-btn">Нормализовать</button>
    </form>

    <div id="result"></div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('normalizeForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const resultDiv = document.getElementById('result');

        try {
            const response = await fetch('{{ route('normalize') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    type: formData.get('type'),
                    query: formData.get('query')
                })
            });

            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Ошибка сервера');

            const result = data.result;
            const displayValue = result?.value || result?.unrestricted_value || 'Ничего не найдено';

            let html = '<div class="result-value">' + displayValue + '</div>';
            if (data.stale) {
    html += '<span class="badge badge-stale">⚠ Устаревший кэш (API недоступен)</span>';
} else {
    html += '<span class="badge ' + (data.from_cache ? 'badge-cache' : 'badge-api') + '">';
    html += data.from_cache ? '✓ Из кэша' : '↻ Из DaData';
    html += '</span>';
}

            if (result && Object.keys(result).length > 0 && !result.error) {
                html += '<details><summary>Показать полный ответ DaData</summary>';
                html += '<pre>' + JSON.stringify(result, null, 2) + '</pre></details>';
            } else if (result?.error) {
                html += '<p class="error">Ошибка: ' + result.error + '</p>';
            } else {
                html += '<p class="error">Ничего не найдено.</p>';
            }

            resultDiv.innerHTML = html;
            resultDiv.style.display = 'block';
            resultDiv.classList.add('fade-in');
        } catch (error) {
            resultDiv.innerHTML = '<p class="error">Ошибка: ' + error.message + '</p>';
            resultDiv.style.display = 'block';
        }
    });
</script>
@endsection