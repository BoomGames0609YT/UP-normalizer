<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Статистика</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .stat-box { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .stat-value { font-size: 32px; font-weight: bold; color: #007bff; }
        a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Статистика за сегодня</h1>
    
    <div class="stat-box">
        <p>Всего запросов:</p>
        <div class="stat-value">{{ $today->total_requests ?? 0 }}</div>
    </div>
    
    <div class="stat-box">
        <p>Попаданий в кэш:</p>
        <div class="stat-value">{{ $today->cache_hits ?? 0 }}</div>
    </div>
    
    <div class="stat-box">
        <p>Обращений к DaData:</p>
        <div class="stat-value">{{ $today->da_data_calls ?? 0 }}</div>
    </div>
    
    <p><a href="{{ route('home') }}">На главную</a></p>
</body>
</html>
