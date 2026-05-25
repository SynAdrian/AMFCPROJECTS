<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greetings | AMFC</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #eef4fb;
            --ink: #19324a;
            --muted: #5f7387;
            --accent: #214e73;
            --accent-2: #3d739f;
            --surface: rgba(255, 255, 255, 0.92);
            --line: rgba(20, 43, 66, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            font-family: Arial, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(61, 115, 159, 0.2), transparent 34%),
                radial-gradient(circle at bottom right, rgba(33, 78, 115, 0.16), transparent 32%),
                var(--bg);
        }

        .greeting-shell {
            width: min(640px, 100%);
            padding: 32px;
            border: 1px solid var(--line);
            border-radius: 24px;
            background: var(--surface);
            box-shadow: 0 24px 60px rgba(18, 38, 58, 0.14);
            backdrop-filter: blur(8px);
        }

        .eyebrow {
            margin: 0 0 10px;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            font-size: 0.76rem;
            font-weight: 700;
            color: var(--accent-2);
        }

        h1 {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3.2rem);
            line-height: 1.05;
        }

        .lead {
            margin: 16px 0 0;
            font-size: 1.05rem;
            color: var(--muted);
        }

        .detail-card {
            margin-top: 24px;
            padding: 18px 20px;
            border-radius: 18px;
            background: linear-gradient(135deg, #edf5ff 0%, #ffffff 100%);
            border: 1px solid rgba(33, 78, 115, 0.12);
        }

        .detail-label {
            display: block;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--accent-2);
        }

        .detail-card strong {
            font-size: 1.2rem;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 24px;
        }

        .actions a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 140px;
            padding: 12px 16px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .actions a:hover {
            transform: translateY(-1px);
        }

        .primary {
            color: #fff;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-2) 100%);
            box-shadow: 0 14px 24px rgba(33, 78, 115, 0.18);
        }

        .secondary {
            color: var(--accent);
            background: #fff;
            border: 1px solid rgba(33, 78, 115, 0.16);
        }

        @media (max-width: 640px) {
            .greeting-shell {
                padding: 24px;
            }

            .actions a {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <main class="greeting-shell">
        <p class="eyebrow">AMFC</p>
        <h1>Greetings from Laravel</h1>
        <p class="lead">Welcome, {{ $name }}. The app is now rendering a proper page instead of raw output.</p>

        <div class="detail-card">
            <span class="detail-label">Address</span>
            <strong>{{ $address }}</strong>
        </div>

        <div class="actions">
            <a href="{{ url('/') }}" class="primary">Home</a>
            <a href="{{ route('studentHomePageRoute') }}" class="secondary">Student Home</a>
        </div>
    </main>
</body>
</html>