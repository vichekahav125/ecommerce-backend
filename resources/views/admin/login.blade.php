<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Login</title>
    <style>
        body {
            font-family: system-ui, Segoe UI, Roboto, Arial, sans-serif;
            margin: 0;
            background: #0b1220;
            color: #e5e7eb
        }

        .wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px
        }

        .card {
            width: 100%;
            max-width: 420px;
            background: #111b31;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 16px;
            padding: 22px
        }

        h1 {
            margin: 0 0 14px;
            font-size: 20px
        }

        label {
            display: block;
            margin: 14px 0 6px;
            font-size: 13px;
            color: #cbd5e1
        }

        input {
            width: 100%;
            box-sizing: border-box;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, .14);
            background: #0f172a;
            color: #e5e7eb;
            padding: 12px 12px;
            outline: none
        }

        .btn {
            margin-top: 16px;
            width: 100%;
            border: none;
            border-radius: 12px;
            background: #4f46e5;
            color: white;
            padding: 12px 14px;
            font-weight: 600;
            cursor: pointer
        }

        .error {
            margin-top: 12px;
            background: rgba(239, 68, 68, .12);
            border: 1px solid rgba(239, 68, 68, .35);
            color: #fecaca;
            padding: 10px 12px;
            border-radius: 12px;
            font-size: 13px
        }

        .hint {
            margin-top: 10px;
            color: #94a3b8;
            font-size: 12px
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="card">
            <h1>Admin Login</h1>

            @if (session('error'))
                <div class="error">{{ session('error') }}</div>
            @endif

            <form method="POST" action="/admin/login">
                @csrf
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="email" required />

                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required />

                <button class="btn" type="submit">Login</button>
                <div class="hint">Don't have an admin account? <a href="{{ route('admin.register') }}" style="color:#93c5fd;">Register here</a></div>
                <div class="hint">After successful login, you'll go straight to your admin dashboard.</div>
            </form>
        </div>
    </div>
</body>

</html>
