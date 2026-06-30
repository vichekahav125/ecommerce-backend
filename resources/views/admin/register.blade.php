<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Register</title>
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
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: block;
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
            font-size: 12px;
            text-align: center;
        }

        .alt {
            margin-top: 12px;
            text-align: center;
            font-size: 13px;
            color: #94a3b8;
        }

        .alt a {
            color: #93c5fd;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="card">
            <h1>Admin Register</h1>

            @if (session('success'))
                <div class="error" style="border-color: rgba(34,197,94,.35); color:#86efac; background: rgba(34,197,94,.12);">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.register.submit') }}">
                @csrf
                <label for="name">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required />

                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required />

                <label for="password">Password</label>
                <input id="password" name="password" type="password" required />

                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required />

                <button class="btn" type="submit">Register Admin</button>

                <div class="alt">
                    Already have an account? <a href="{{ route('admin.login') }}">Login</a>
                </div>
                <div class="hint">After registration, you will be redirected to login.</div>
            </form>
        </div>
    </div>
</body>

</html>
