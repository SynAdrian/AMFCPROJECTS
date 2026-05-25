<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance | AMFC</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f5efe3;
            --surface: rgba(255, 255, 255, 0.92);
            --ink: #181818;
            --muted: #5f5a4d;
            --border: rgba(28, 24, 18, 0.12);
            --shadow: 0 28px 70px rgba(58, 42, 6, 0.14);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(255, 214, 115, 0.42), transparent 32%),
                radial-gradient(circle at bottom right, rgba(0, 0, 0, 0.05), transparent 30%),
                var(--bg);
        }

        .shell {
            width: min(980px, calc(100% - 32px));
            margin: 0 auto;
            padding: 18px 0 28px;
        }

        .hero {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.96), rgba(255, 251, 238, 0.98));
            border: 1px solid var(--border);
            border-radius: 30px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .topbar {
            padding: 26px 28px;
            border-bottom: 1px solid var(--border);
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, rgba(255, 233, 168, 0.56), rgba(255, 255, 255, 0.75));
        }

        .topbar h1 {
            margin: 0;
            font-size: clamp(1.5rem, 2.6vw, 2.3rem);
            line-height: 1;
        }

        .topbar p {
            margin: 8px 0 0;
            color: var(--muted);
            max-width: 68ch;
            line-height: 1.6;
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 999px;
            background: #fff7d2;
            border: 1px solid rgba(0, 0, 0, 0.08);
            color: #6f5200;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-size: 0.74rem;
            white-space: nowrap;
        }

        .content {
            display: grid;
            gap: 20px;
            padding: 28px;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 22px;
            box-shadow: 0 16px 34px rgba(0, 0, 0, 0.05);
        }

        .panel h2 {
            margin-top: 0;
        }

        .selected-list {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .selected-list li {
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid rgba(0, 0, 0, 0.08);
            word-break: break-word;
        }

        @media (max-width: 640px) {
            .shell {
                width: min(100%, calc(100% - 18px));
                padding: 9px 0 18px;
            }

            .topbar,
            .content {
                padding-left: 16px;
                padding-right: 16px;
            }
        }
    </style>
</head>
<body>
    <main class="shell">
        <section class="hero">
            <header class="topbar">
                <div>
                    <div class="status-chip">Maintenance Control Center</div>
                    <h1>Under Maintenance</h1>
                    <p>This website is temporarily unavailable while updates are in progress.</p>
                </div>
            </header>

            <div class="content">
                <section class="panel">
                    <h2>Under Maintenance</h2>
                    <p>503 Service Temporarily Unavailable</p>
                </section>
            </div>
        </section>
    </main>
</body>
</html>
