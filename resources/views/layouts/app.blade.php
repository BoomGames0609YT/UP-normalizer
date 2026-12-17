<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UP Normalizer')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0a0e1a;
            --surface: rgba(18, 24, 42, 0.75);
            --border: rgba(100, 255, 218, 0.15);
            --cyan: #64ffda;
            --purple: #bd93f9;
            --text: #ccd6f6;
            --muted: #8892b0;
        }
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }
        #stars {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 0;
            pointer-events: none;
        }
        header {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            background: rgba(10, 14, 26, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 0 40px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .logo {
            font-size: 20px;
            font-weight: 700;
            color: var(--cyan);
            text-decoration: none;
            letter-spacing: 1px;
        }
        .logo span { color: var(--purple); }
        nav { display: flex; gap: 8px; }
        nav a {
            color: var(--muted);
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.25s ease;
            position: relative;
        }
        nav a:hover, nav a.active {
            color: var(--cyan);
            background: rgba(100, 255, 218, 0.08);
        }
        nav a::after {
            content: '';
            position: absolute;
            bottom: 0; left: 50%;
            width: 0; height: 2px;
            background: var(--cyan);
            transition: all 0.25s ease;
            transform: translateX(-50%);
        }
        nav a:hover::after, nav a.active::after { width: 60%; }
        main {
            position: relative;
            z-index: 1;
            padding: 100px 20px 60px;
            max-width: 1000px;
            margin: 0 auto;
        }
        footer {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 30px 20px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 13px;
        }
        footer a {
            color: var(--cyan);
            text-decoration: none;
            transition: color 0.2s;
        }
        footer a:hover { color: var(--purple); }
        .card {
            background: var(--surface);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 30px;
            transition: all 0.3s ease;
        }
        .card:hover {
            border-color: rgba(100, 255, 218, 0.35);
            box-shadow: 0 8px 32px rgba(100, 255, 218, 0.08);
        }
        .btn {
            display: inline-block;
            padding: 14px 32px;
            background: linear-gradient(135deg, var(--cyan), var(--purple));
            color: #0a0e1a;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(100, 255, 218, 0.3);
        }
        .btn::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }
        .btn:hover::before { left: 100%; }
        h1 { font-size: 36px; color: var(--cyan); margin-bottom: 16px; }
        h2 { font-size: 24px; color: var(--text); margin-bottom: 12px; }
        .fade-in { animation: fadeIn 0.5s ease forwards; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 768px) {
            header { padding: 0 16px; }
            nav a { padding: 6px 10px; font-size: 13px; }
            h1 { font-size: 26px; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <canvas id="stars"></canvas>

    <header>
        <a href="{{ route('home') }}" class="logo">UP<span>Normalizer</span></a>
        <nav>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Главная</a>
            <a href="{{ route('normalize.form') }}" class="{{ request()->routeIs('normalize.form') ? 'active' : '' }}">Нормализатор</a>
            <a href="{{ route('history') }}" class="{{ request()->routeIs('history') ? 'active' : '' }}">История</a>
            <a href="{{ route('stats') }}" class="{{ request()->routeIs('stats') ? 'active' : '' }}">Статистика</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>UP Normalizer &copy; {{ date('Y') }} &mdash;
            <a href="https://github.com/BoomGames0609YT/UP-normalizer" target="_blank">GitHub</a>
            &mdash; Автор: <a href="https://github.com/BoomGames0609YT" target="_blank">BoomGames0609YT</a>
        </p>
    </footer>

    <script>
        const canvas = document.getElementById('stars');
        const ctx = canvas.getContext('2d');
        let stars = [];
        let mouse = { x: 0, y: 0 };

        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resize);
        resize();

        function createStars() {
            stars = [];
            const count = Math.floor((canvas.width * canvas.height) / 4000);
            for (let i = 0; i < count; i++) {
                stars.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    r: Math.random() * 1.5 + 0.3,
                    baseAlpha: Math.random() * 0.6 + 0.2,
                    phase: Math.random() * Math.PI * 2,
                    speed: Math.random() * 0.02 + 0.005,
                    depth: Math.random() * 0.5 + 0.5
                });
            }
        }
        createStars();
        window.addEventListener('resize', createStars);

        window.addEventListener('mousemove', e => {
            mouse.x = (e.clientX / window.innerWidth - 0.5) * 2;
            mouse.y = (e.clientY / window.innerHeight - 0.5) * 2;
        });

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const t = Date.now() * 0.001;
            stars.forEach(s => {
                const alpha = s.baseAlpha + Math.sin(t * s.speed * 10 + s.phase) * 0.3;
                const px = s.x + mouse.x * 15 * s.depth;
                const py = s.y + mouse.y * 15 * s.depth;
                ctx.beginPath();
                ctx.arc(px, py, s.r, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(200, 220, 255, ${Math.max(0, alpha)})`;
                ctx.fill();
            });
            requestAnimationFrame(animate);
        }
        animate();
    </script>
    @yield('scripts')
</body>
</html>