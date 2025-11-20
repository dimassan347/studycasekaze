<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Reservasi Ruang Rapat</title>
    <style>
        :root {
            font-family: 'Inter', 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #0f172a;
            background-color: #f8fafc;
        }
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            background: #f8fafc;
            color: #0f172a;
        }
        a {
            color: inherit;
            text-decoration: none;
        }
        img {
            max-width: 100%;
            display: block;
        }
        .page-shell {
            width: min(1180px, 100% - 3.5rem);
            margin-inline: auto;
        }
        .site-header {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.25rem 0;
        }
        .brand-block {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }
        .logo {
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            font-size: 1.05rem;
        }
        .logo span {
            color: #2563eb;
        }
        .brand-tagline {
            margin: 0;
            color: #64748b;
            font-size: 0.9rem;
        }
        .header-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .ghost-btn,
        .primary-btn,
        .outline-btn {
            border-radius: 999px;
            padding: 0.55rem 1.25rem;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform 150ms ease, box-shadow 150ms ease;
        }
        .ghost-btn {
            background: transparent;
            border-color: rgba(15, 23, 42, 0.1);
            color: #475569;
        }
        .outline-btn {
            background: transparent;
            border-color: rgba(37, 99, 235, 0.4);
            color: #2563eb;
        }
        .primary-btn {
            background: #2563eb;
            color: #fff;
        }
        .ghost-btn:hover,
        .outline-btn:hover,
        .primary-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 18px rgba(37, 99, 235, 0.25);
        }
        main {
            padding-bottom: 4rem;
        }
        .flash-zone {
            margin-top: 1.5rem;
        }
        .status,
        .error {
            border-radius: 16px;
            padding: 1rem 1.25rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        .status {
            background: #ecfccb;
            color: #3f6212;
        }
        .error {
            background: #fee2e2;
            color: #b91c1c;
        }
        .hero {
            padding-top: 3rem;
            padding-bottom: 2rem;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 3rem;
            align-items: center;
        }
        .hero-title {
            font-size: clamp(2.2rem, 4vw, 3.2rem);
            line-height: 1.2;
            margin-bottom: 1rem;
        }
        .hero-subtitle {
            font-size: 1.1rem;
            color: #475569;
            margin-bottom: 1.5rem;
        }
        .hero-stats {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }
        .hero-stat {
            font-size: 1.35rem;
            font-weight: 700;
        }
        .hero-stat span {
            display: block;
            color: #94a3b8;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .hero-media {
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 25px 55px rgba(15, 23, 42, 0.15);
        }
        .search-panel {
            margin-top: 2rem;
            background: #fff;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 25px 45px rgba(15, 23, 42, 0.12);
            display: flex;
            align-items: stretch;
            gap: 0;
            padding: 0.25rem;
            flex-wrap: wrap;
        }
        .search-panel label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
        }
        .search-panel .field {
            flex: 1;
            min-width: 180px;
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
            padding: 0.75rem 1.25rem;
            border-right: 1px solid #e5e7eb;
        }
        .search-panel .field:last-of-type {
            border-right: none;
        }
        .search-panel input,
        .search-panel select {
            border: none;
            outline: none;
            background: transparent;
            padding: 0.4rem 0.2rem;
            font-size: 1rem;
            color: #0f172a;
        }
        .search-panel button {
            border-radius: 999px;
            padding: 0.9rem 2.5rem;
            border: none;
            background: #111827;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }
        .room-gallery {
            margin-top: 2.5rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
        }
        .room-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            min-height: 340px;
        }
        .room-card img {
            height: 180px;
            object-fit: cover;
        }
        .room-card-body {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            flex: 1;
        }
        .muted {
            color: #64748b;
            font-size: 0.95rem;
        }
        .badge-row {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .pill {
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            background: #eef2ff;
            color: #312e81;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .room-card-footer {
            padding: 0 1.25rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 600;
        }
        .secondary-section {
            margin-top: 4rem;
        }
        .secondary-card {
            background: #fff;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        }
        .site-footer {
            background: #0f172a;
            color: #cbd5f5;
            padding: 2.5rem 0;
            margin-top: 4rem;
        }
        .footer-row {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            font-size: 0.95rem;
        }
        .time-spinner {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            background: #f8fafc;
            border: 1px solid #e0e7ff;
            border-radius: 14px;
            padding: 0.8rem 1rem;
            max-width: 260px;
        }
        .time-spinner .spinner-column {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.35rem;
        }
        .time-spinner button[data-time-action] {
            border: none;
            background: #e0e7ff;
            border-radius: 10px;
            padding: 0.25rem 0.6rem;
            cursor: pointer;
            font-weight: 600;
            line-height: 1;
        }
        .time-spinner button[data-time-action]:hover {
            background: #c7d2fe;
        }
        .time-spinner input[type="number"] {
            width: 70px;
            text-align: center;
            font-size: 1.4rem;
            border: 1px solid #cbd5f5;
            border-radius: 10px;
            padding: 0.3rem;
            background: #fff;
        }
        .time-spinner span {
            font-size: 1.3rem;
            font-weight: 700;
            color: #4c1d95;
        }
        @media (max-width: 768px) {
            .header-row {
                flex-direction: column;
                align-items: flex-start;
            }
            .search-panel {
                border-radius: 24px;
            }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="page-shell header-row">
            <div class="brand-block">
                <a href="{{ route('rooms.index') }}" class="logo" style="display:inline-block;color:inherit;">
                    Ruang<span>Meet</span>
                </a>
                <p class="brand-tagline">Dashboard reservasi ruang rapat perusahaan.</p>
            </div>
            <div class="header-actions">
                @auth
                    <span style="color:#475569;font-weight:600;">Halo, {{ auth()->user()->name }}</span>
                    <a href="{{ route('reservations.history') }}" class="ghost-btn">Riwayat</a>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline">
                        @csrf
                        <button type="submit" class="primary-btn">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="ghost-btn">Masuk</a>
                    <a href="{{ route('register') }}" class="primary-btn">Daftar</a>
                @endauth
            </div>
        </div>
    </header>
    <main>
        <div class="page-shell flash-zone">
            @if(session('status'))
                <div class="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="error">
                    <strong>Terjadi kesalahan:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="page-shell footer-row">
            <div>
                <div class="logo" style="color:#fff;margin-bottom:0.35rem;">Ruang<span>Meet</span></div>
                <p style="margin:0;">Platform reservasi ruang rapat modern untuk tim kolaboratif.</p>
            </div>
            <div style="text-align:right;">
                <p style="margin:0;">support@ruangmeet.id</p>
                <p style="margin:0;">021-1234-5678</p>
            </div>
        </div>
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const pad = (value) => String(value).padStart(2, '0');
            const clamp = (value, min, max) => Math.min(Math.max(value, min), max);

            document.querySelectorAll('[data-time-spinner]').forEach((spinner) => {
                const target = spinner.querySelector('[data-time-target]');
                const hourInput = spinner.querySelector('[data-time-hour]');
                const minuteInput = spinner.querySelector('[data-time-minute]');
                const minuteStep = parseInt(spinner.dataset.timeStep ?? '5', 10);

                if (!target || !hourInput || !minuteInput) {
                    return;
                }

                const sync = (roundMinutes = false) => {
                    let hour = parseInt(hourInput.value, 10);
                    let minute = parseInt(minuteInput.value, 10);

                    hour = clamp(isNaN(hour) ? 0 : hour, 0, 23);
                    minute = clamp(isNaN(minute) ? 0 : minute, 0, 59);

                    if (roundMinutes) {
                        minute -= minute % minuteStep;
                    }

                    const hourString = pad(hour);
                    const minuteString = pad(minute);

                    hourInput.value = hourString;
                    minuteInput.value = minuteString;
                    target.value = `${hourString}:${minuteString}`;
                };

                const adjust = (input, delta, min, max, step = 1) => {
                    let value = parseInt(input.value, 10);
                    value = isNaN(value) ? min : value;
                    value += delta * step;
                    if (value > max) value = min;
                    if (value < min) value = max;
                    input.value = value;
                    sync(true);
                };

                spinner.querySelectorAll('[data-time-action]').forEach((button) => {
                    button.addEventListener('click', () => {
                        const action = button.dataset.timeAction;
                        switch (action) {
                            case 'hour-up':
                                adjust(hourInput, 1, 0, 23);
                                break;
                            case 'hour-down':
                                adjust(hourInput, -1, 0, 23);
                                break;
                            case 'minute-up':
                                adjust(minuteInput, 1, 0, 59, minuteStep);
                                break;
                            case 'minute-down':
                                adjust(minuteInput, -1, 0, 59, minuteStep);
                                break;
                        }
                    });
                });

                [hourInput, minuteInput].forEach((input) => {
                    input.addEventListener('input', () => sync());
                    input.addEventListener('blur', () => sync(true));
                    input.addEventListener('keydown', (event) => {
                        if (event.key === 'ArrowUp') {
                            event.preventDefault();
                            const action = input.dataset.timeHour !== undefined ? 'hour-up' : 'minute-up';
                            spinner.querySelector(`[data-time-action="${action}"]`).click();
                        }
                        if (event.key === 'ArrowDown') {
                            event.preventDefault();
                            const action = input.dataset.timeHour !== undefined ? 'hour-down' : 'minute-down';
                            spinner.querySelector(`[data-time-action="${action}"]`).click();
                        }
                    });
                });

                const form = spinner.closest('form');
                if (form) {
                    form.addEventListener('submit', () => sync(true));
                }

                sync(true);
            });
        });
    </script>
</body>
</html>
