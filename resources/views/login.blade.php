<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in page</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 24px;
        }

        h1 {
            margin: 0 0 16px;
            font-size: 24px;
            color: #111827;
        }

        .alert {
            margin-bottom: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            background: #fee2e2;
            color: #991b1b;
            font-size: 14px;
        }

        .alert.success {
            background: #dcfce7;
            color: #166534;
        }

        .field {
            margin-bottom: 14px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #374151;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .error {
            color: #b91c1c;
            font-size: 12px;
            margin-top: 4px;
        }

        button {
            width: 100%;
            padding: 11px 12px;
            border: none;
            border-radius: 8px;
            background: #111827;
            color: #ffffff;
            font-size: 14px;
            cursor: pointer;
        }

        .helper-link {
            margin-top: 12px;
            text-align: center;
        }

        .helper-link a {
            color: #111827;
            font-size: 14px;
            text-decoration: none;
        }

        .helper-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Log in page</h1>

        @if (session('status'))
            <div class="alert success">{{ session('status') }}</div>
        @endif

        @if (!empty($msg))
            <div class="alert">{{ $msg }}</div>
        @endif

        @if ($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.request') }}">
            @csrf

            <div class="field">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required>
                @error('username')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Log in</button>
        </form>

        <div class="helper-link">
            <a href="{{ route('password.reset.form') }}">Reset Password</a>
        </div>
    </div>
</body>
</html>
