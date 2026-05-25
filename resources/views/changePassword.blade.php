<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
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
            background: #dcfce7;
            color: #166534;
            font-size: 14px;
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
        <h1>Change Password</h1>

        @if (!empty($user))
            <p style="margin: 0 0 12px; color: #374151; font-size: 14px;">User: {{ $user->username ?? $user->email ?? $user->name ?? ('#'.$user->id) }}</p>
        @endif

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.change.request') }}">
            @csrf

            @if (!empty($user))
                <input type="hidden" name="user_id" value="{{ $user->id }}">
            @endif

            <div class="field">
                <label for="current_password">Current Password</label>
                <input id="current_password" type="password" name="current_password" required>
                @error('current_password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password">New Password</label>
                <input id="password" type="password" name="password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm New Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
            </div>

            <button type="submit">Update Password</button>
        </form>

        <div class="helper-link">
            @if (!empty($user) && ($user->role ?? null) === 'student')
                <a href="{{ route('studentHomePageRoute') }}">Back to Home</a>
            @else
                <a href="{{ route('users.index') }}">Back to Users</a>
            @endif
        </div>
    </div>
</body>
</html>
