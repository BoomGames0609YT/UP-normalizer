<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Нормализация данных</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background: #007bff; color: white; padding: 12px 24px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0056b3; }
        #result { margin-top: 20px; padding: 20px; background: #f8f9fa; border-radius: 4px; display: none; border-left: 4px solid #28a745; }
        .address-line { font-size: 22px; font-weight: bold; color: #212529; margin-bottom: 10px; }
        .cache-badge { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .cache-hit { background: #28a745; color: white; }
        .cache-miss { background: #ffc107; color: #212529; }
        details { margin-top: 15px; }
        summary { cursor: pointer; color: #007bff; font-size: 14px; }
        summary:hover { text-decoration: underline; }
        pre { background: #fff; padding: 15px; border-radius: 4px; overflow-x: auto; font-size: 13px; max-height: 400px; overflow-y: auto; }
        a { color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .error { color: #dc3545; }
    </style>
</head>
<body>
    <h1>Нормализация данных через DaData</h1>

    <form id="normalizeForm">
        <div class="form-group">
            <label for="type">Тип данных:</label>
            <select name="type" id="type" required>
                <option value="address">Адрес</option>
                <option value="party">Организация (ИНН)</option>
                <option value="fio">ФИО</option>
                <option value="email">Email</option>
                <option value="phone">Телефон</option>
            </select>
        </div>

        <div class="form-group">
            <label for="query">Введите данные:</label>
            <input type="text" name="query" id="query" placeholder="мск ул ленина 5" required>
        </div>

        <button type="submit">Нормализовать</button>
    </form>

    <div id="result"></div>

    <p><a href="{{ route('stats') }}">Посмотреть статистику</a></p>

    <script>
        document.getElementById('normalizeForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const resultDiv = document.getElementById('result');
            const type = formData.get('type');

            try {
                const response = await fetch('{{ route('normalize') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        type: type,
                        query: formData.get('query')
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Ошибка сервера');
                }

                const result = data.result;
                const displayValue = result?.value || result?.unrestricted_value || 'Ничего не найдено';

                let html = '<div class="address-line">' + displayValue + '</div>';
                html += '<span class="cache-badge ' + (data.from_cache ? 'cache-hit' : 'cache-miss') + '">';
                html += data.from_cache ? '✓ Из кэша' : '↻ Из DaData';
                html += '</span>';

                if (result && Object.keys(result).length > 0 && !result.error) {
                    html += '<details><summary>Показать полный ответ DaData</summary>';
                    html += '<pre>' + JSON.stringify(result, null, 2) + '</pre>';
                    html += '</details>';
                } else if (result?.error) {
                    html += '<p class="error">Ошибка: ' + result.error + '</p>';
                } else {
                    html += '<p class="error">Ничего не найдено. Попробуйте другой запрос.</p>';
                }

                resultDiv.innerHTML = html;
                resultDiv.style.display = 'block';

            } catch (error) {
                resultDiv.innerHTML = '<p class="error">Ошибка: ' + error.message + '</p>';
                resultDiv.style.display = 'block';
            }
        });
    </script>
</body>
</html>