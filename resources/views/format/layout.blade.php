<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AMFC')</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    @vite('resources/js/app.js')
    

    <style>
        :root {
            --bg: #eef3f8;
            --surface: #ffffff;
            --surface-soft: #f6faff;
            --line: #d7e3ef;
            --line-strong: #c7d8ea;
            --ink: #23374d;
            --ink-muted: #5c738b;
            --brand-1: #173958;
            --brand-2: #2d5a80;
            --danger-1: #d54a4a;
            --danger-2: #9e1f2c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background:
                radial-gradient(circle at 0% 0%, #f8fbff 0%, transparent 38%),
                radial-gradient(circle at 100% 0%, #eaf2fb 0%, transparent 30%),
                var(--bg);
            color: var(--ink);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header */
        header {
            background: linear-gradient(110deg, #142f4a 0%, #274f72 100%);
            padding: 0.85rem 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 0.5rem;
        }

        nav a {
            color: #d6e4f3;
            text-decoration: none;
            padding: 0.4rem 0.9rem;
            border-radius: 999px;
            font-size: 0.9rem;
            transition: background 0.2s ease, color 0.2s ease;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
        }

        /* Main */
        main {
            max-width: 1100px;
            width: 100%;
            margin: 2rem auto;
            padding: 2rem;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 20px 36px rgba(24, 48, 76, 0.08);
            flex: 1;
        }

        /* Footer */
        footer {
            background: linear-gradient(110deg, #142f4a 0%, #274f72 100%);
            color: #d0dceb;
            text-align: center;
            padding: 1rem;
            font-size: 0.85rem;
            margin-top: auto;
        }

        /* Headings */
        h1 {
            font-size: 1.75rem;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        h2 {
            font-size: 1.3rem;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        /* Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .card {
            background: #f8f9fa;
            border: 1px solid #dde1e7;
            border-left: 4px solid #2c3e50;
            border-radius: 6px;
            padding: 1.25rem;
        }

        .card h3 { font-size: 1rem; color: #2c3e50; margin-bottom: 0.25rem; }
        .card p  { color: #666; font-size: 0.9rem; margin: 0; }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            padding: 0.7rem 0.9rem;
            border: 1px solid #dde1e7;
            text-align: left;
            font-size: 0.9rem;
        }

        thead th {
            background: #2c3e50;
            color: white;
            font-weight: 600;
        }

        tbody tr:nth-child(even) { background: #f8f9fa; }
        tbody tr:hover           { background: #eef1f5; }

        /* Form layout */
        .page-heading {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #dde1e7;
        }

        .page-heading .eyebrow {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #888;
            margin-bottom: 0.25rem;
        }

        .page-heading p:not(.eyebrow) {
            color: #666;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        .student-form {
            margin-top: 1.25rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-field-full {
            grid-column: 1 / -1;
        }

        .form-field {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .form-field label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #444;
        }

        .form-field input,
        .form-field textarea,
        .form-field select {
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
            font-family: inherit;
            border: 1px solid #ccc;
            border-radius: 4px;
            outline: none;
            background: #fff;
            color: #333;
        }

        .form-field input:focus,
        .form-field textarea:focus,
        .form-field select:focus {
            border-color: #2c3e50;
        }

        .form-field textarea {
            min-height: 100px;
            resize: vertical;
        }

        .form-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #dde1e7;
        }

        .button-primary {
            padding: 0.5rem 1.25rem;
            background: linear-gradient(130deg, var(--brand-1) 0%, var(--brand-2) 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 10px 18px rgba(23, 57, 88, 0.16);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .button-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 22px rgba(23, 57, 88, 0.22);
        }

        .button-secondary {
            padding: 0.5rem 1.25rem;
            background: #fff;
            color: #34506c;
            border: 1px solid var(--line-strong);
            border-radius: 8px;
            font-size: 0.9rem;
            cursor: pointer;
            text-decoration: none;
        }

        .button-secondary:hover { background: #f0f0f0; }

        .button-danger {
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, var(--danger-1) 0%, var(--danger-2) 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 8px 16px rgba(158, 31, 44, 0.22);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .button-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(158, 31, 44, 0.28);
        }

        .student-list-shell {
            padding: 1.25rem;
            border: 1px solid #dbe4ee;
            border-radius: 10px;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            box-shadow: 0 14px 28px rgba(36, 61, 86, 0.08);
        }

        .student-list-heading {
            margin-bottom: 1rem;
        }

        .student-list-toolbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .student-list-count {
            margin: 0;
            color: #4a596a;
            font-size: 0.92rem;
        }

        .student-list-count strong {
            color: #1f3b57;
            font-size: 1rem;
        }

        .student-table-wrap {
            overflow-x: auto;
            border-radius: 8px;
        }

        .student-table {
            min-width: 880px;
            margin-top: 0;
        }

        .student-table thead th {
            background: linear-gradient(135deg, #2a4a69 0%, #213b54 100%);
            color: #fff;
            letter-spacing: 0.02em;
        }

        .student-table tbody tr:nth-child(even) {
            background: #fbfdff;
        }

        .student-table tbody tr:hover {
            background: #eef5ff;
        }

        .student-name-cell {
            font-weight: 600;
            color: #263a4f;
        }

        .student-description {
            color: #4b5f73;
            max-width: 260px;
        }

        .table-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            align-items: center;
        }

        .table-actions .action-link {
            min-width: 64px;
            justify-content: center;
            padding: 0.45rem 0.8rem;
            font-size: 0.84rem;
        }

        .inline-action-form {
            margin: 0;
        }

        .empty-row {
            padding: 1.25rem;
            color: #667788;
            font-style: italic;
        }

        .student-detail-shell {
            border: 1px solid #dbe4ee;
            border-radius: 10px;
            padding: 1.25rem;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            box-shadow: 0 14px 28px rgba(36, 61, 86, 0.08);
        }

        .student-detail-heading {
            margin-bottom: 1rem;
        }

        .student-detail-banner {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            margin-bottom: 1rem;
            padding: 0.9rem;
            border: 1px solid #e2e9f0;
            border-radius: 8px;
            background: linear-gradient(135deg, #eff5fd 0%, #ffffff 100%);
        }

        .student-detail-avatar {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.04em;
            background: linear-gradient(135deg, #2f5a84 0%, #1f3953 100%);
            box-shadow: 0 8px 16px rgba(31, 57, 83, 0.24);
        }

        .student-detail-title-wrap h2 {
            margin-bottom: 0.25rem;
        }

        .student-degree-pill {
            display: inline-block;
            margin: 0;
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            background: #e5eef9;
            color: #264566;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .student-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .student-detail-card {
            border: 1px solid #e2e9f0;
            border-radius: 8px;
            background: #fff;
            padding: 1rem;
        }

        .student-detail-card h3 {
            margin-bottom: 0.75rem;
            padding-bottom: 0.4rem;
            font-size: 1rem;
            color: #284867;
            border-bottom: 1px solid #edf2f7;
        }

        .student-detail-card dl {
            display: grid;
            gap: 0.7rem;
        }

        .detail-row dt {
            color: #6c8197;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.76rem;
            margin-bottom: 0.1rem;
            font-weight: 600;
        }

        .detail-row dd {
            margin: 0;
            color: #1e3347;
            font-size: 0.95rem;
            font-weight: 600;
            word-break: break-word;
        }

        .student-detail-card-wide {
            grid-column: 1 / -1;
        }

        .student-detail-card p {
            margin: 0;
            color: #4c5e71;
            line-height: 1.6;
        }

        .student-detail-actions {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e9f0;
        }

        .pagination-center {
            display: flex;
            justify-content: center;
            margin-top: 1rem;
        }

        .pagination-center .pagination {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .pagination-center .page-link {
            display: block;
            padding: 0.45rem 0.75rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            color: #2c3e50;
            background: #fff;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .pagination-center .page-link:hover {
            background: #f0f0f0;
        }

        .pagination-center .page-item.active .page-link {
            background: #2c3e50;
            border-color: #2c3e50;
            color: #fff;
        }

        .pagination-center .page-item.disabled .page-link {
            color: #999;
            background: #f7f7f7;
            border-color: #ddd;
            cursor: not-allowed;
        }

        .entity-shell {
            border: 1px solid #d7e3ef;
            border-radius: 14px;
            background: linear-gradient(180deg, #ffffff 0%, #f6faff 100%);
            box-shadow: 0 18px 34px rgba(20, 44, 70, 0.08);
            overflow: hidden;
        }

        .entity-header {
            padding: 1rem 1.2rem;
            border-bottom: 1px solid #e5edf6;
            background: linear-gradient(120deg, #173958 0%, #2d5a80 100%);
            color: #fff;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.8rem;
        }

        .entity-header h2,
        .entity-header h3 {
            margin: 0;
            color: #fff;
        }

        .entity-kicker {
            margin: 0 0 0.3rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: 0.74rem;
            color: #c7def2;
            font-weight: 700;
        }

        .entity-subtitle {
            margin: 0.25rem 0 0;
            color: #5e748b;
            font-size: 0.9rem;
        }

        .entity-body {
            padding: 1.2rem;
        }

        .entity-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            align-items: center;
        }

        .flash-success,
        .flash-error {
            margin-bottom: 1rem;
            padding: 0.75rem 0.95rem;
            border-radius: 8px;
            font-size: 0.92rem;
            border: 1px solid transparent;
        }

        .flash-success {
            background: #edf9f0;
            color: #1c6b37;
            border-color: #b8e3c5;
        }

        .flash-error {
            background: #fff2f2;
            color: #8f2531;
            border-color: #f1bec4;
        }

        .field-error {
            color: var(--danger-1);
            font-size: 0.85rem;
        }

        .error-list {
            margin: 0.45rem 0 0;
            padding-left: 1.1rem;
        }

        .ajax-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 1000;
        }

        .ajax-modal.is-open {
            display: block;
        }

        .ajax-modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(15, 31, 48, 0.58);
        }

        .ajax-modal-dialog {
            position: relative;
            width: min(920px, calc(100vw - 2rem));
            max-height: calc(100vh - 2rem);
            margin: 1rem auto;
            overflow: auto;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 24px 80px rgba(13, 31, 50, 0.28);
        }

        .ajax-modal-content {
            padding: 1.25rem;
        }

        .ajax-modal-x {
            position: sticky;
            top: 0.75rem;
            float: right;
            z-index: 2;
            width: 2.25rem;
            height: 2.25rem;
            border: 0;
            border-radius: 50%;
            background: var(--brand-1);
            color: #fff;
            cursor: pointer;
            font-size: 1.4rem;
            line-height: 1;
        }

        .ajax-modal-loading,
        .ajax-modal-error {
            padding: 2rem;
            text-align: center;
            color: var(--ink-muted);
        }

        body.ajax-modal-open {
            overflow: hidden;
        }

        .content-table-wrap {
            overflow-x: auto;
            border-radius: 10px;
            border: 1px solid #e1e9f1;
            background: #fff;
        }

        .content-table {
            margin: 0;
            min-width: 760px;
        }

        .content-table thead th {
            background: linear-gradient(135deg, #1c4568 0%, #1a3651 100%);
            color: #fff;
            border-color: #1f4667;
        }

        .content-table tbody tr:nth-child(even) {
            background: #f9fcff;
        }

        .badge-soft {
            display: inline-block;
            padding: 0.25rem 0.62rem;
            border-radius: 999px;
            background: #e4f0ff;
            color: #174b7e;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .form-shell {
            border: 1px solid #d7e3ef;
            border-radius: 12px;
            padding: 1.2rem;
            background: #fff;
        }

        .form-title {
            font-size: 1rem;
            color: #234869;
            margin-bottom: 0.75rem;
            padding-bottom: 0.45rem;
            border-bottom: 1px solid #e6eef6;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.85rem;
            margin: 0.7rem 0 1rem;
        }

        .info-card {
            border: 1px solid #dce8f4;
            border-radius: 10px;
            background: #fff;
            padding: 0.85rem;
        }

        .info-card h4 {
            margin: 0 0 0.45rem;
            font-size: 0.9rem;
            color: #2a4a69;
        }

        .info-card p {
            margin: 0.25rem 0;
            color: #425a71;
            font-size: 0.9rem;
        }

        .profile-hero {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
            margin-bottom: 1rem;
            padding: 1rem;
            border-radius: 10px;
            border: 1px solid #dce8f4;
            background: linear-gradient(135deg, #ecf5ff 0%, #ffffff 100%);
        }

        .avatar-preview {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 8px 16px rgba(32, 64, 96, 0.18);
            background: #f2f4f7;
        }

        .avatar-fallback {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            background: linear-gradient(140deg, #2a5579 0%, #1a3550 100%);
            box-shadow: 0 8px 16px rgba(32, 64, 96, 0.18);
        }

        .profile-name {
            margin: 0;
            color: #1f3e5d;
        }

        .profile-bio {
            margin-top: 0.35rem;
        }

        /* Utility */
        .text-center { text-align: center; }
        .text-muted  { color: #888; }

        @media (max-width: 600px) {
            nav ul      { flex-wrap: wrap; }
            main        { margin: 1rem; padding: 1.25rem; }
            .form-grid  { grid-template-columns: 1fr; }
            .student-list-shell { padding: 0.85rem; }
            .student-list-toolbar { align-items: stretch; }
            .student-list-toolbar .button-primary { width: 100%; text-align: center; }
            .student-detail-shell { padding: 0.85rem; }
            .student-detail-banner { align-items: flex-start; }
            .student-detail-grid { grid-template-columns: 1fr; }
            .student-detail-actions {
                flex-direction: column;
                align-items: stretch;
            }
            .student-detail-actions .button-primary,
            .student-detail-actions .button-secondary {
                width: 100%;
                text-align: center;
            }
            .entity-header {
                padding: 0.85rem;
            }
            .entity-actions {
                width: 100%;
            }
            .entity-actions .button-primary,
            .entity-actions .button-secondary,
            .entity-actions .button-danger {
                width: 100%;
                text-align: center;
            }
            .entity-body {
                padding: 0.85rem;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    @php
        $loggedRole = session('Logged_role');
        $isAuthenticated = session()->has('Logged_id');
    @endphp

    <!-- Header -->
    <header>
        <nav>
            <ul>
                <li><a href="{{ route('studentHomePageRoute') }}">Home</a></li>
                <li><a href="{{ route('studentAboutPageRoute') }}">About Us</a></li>

                @if (! $isAuthenticated)
                    <li><a href="{{ route('login') }}">Log in</a></li>
                @else
                    @if ($loggedRole === 'admin')
                        <li><a href="{{ route('dashboard.admin') }}">Admin Dashboard</a></li>
                        <li><a href="{{ route('students.index') }}">Students</a></li>
                        <li><a href="{{ route('teachers.index') }}">Teachers</a></li>
                        <li><a href="{{ route('users.index') }}">Users</a></li>
                        <li><a href="{{ route('degrees.index') }}">Degrees</a></li>
                    @elseif ($loggedRole === 'teacher')
                        <li><a href="{{ route('dashboard.teacher') }}">Teacher Dashboard</a></li>
                        <li><a href="{{ route('degrees.index') }}">Degrees</a></li>
                    @else
                        <li><a href="{{ route('dashboard.student') }}">Student Dashboard</a></li>
                    @endif

                    <li><a href="{{ route('logout.request') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Log out</a></li>
                @endif
            </ul>
        </nav>
        <form id="logout-form" action="{{ route('logout.request') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        @yield('footer')
        <p>Thank you for visiting our website!</p>
    </footer>
</body>
</html>
