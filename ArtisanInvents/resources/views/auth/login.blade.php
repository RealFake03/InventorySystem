<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ArtisanGroup</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { margin:0; font-family:Inter, "Segoe UI", Tahoma, Arial, sans-serif; background:#f8fafc; display:grid; place-content:center; min-height:100vh; color:#0f172a; }
        .card { width:min(420px, 92vw); background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:22px; }
        .title { margin:0; font-size:28px; color:#0d2f8b; }
        .muted { color:#64748b; margin:6px 0 18px; }
        .label { font-weight:600; display:block; margin-top:10px; }
        .input { width:100%; border:1px solid #cbd5e1; border-radius:8px; padding:10px 12px; margin-top:4px; }
        .btn { margin-top:16px; width:100%; border:none; border-radius:8px; padding:10px 12px; background:#0d2f8b; color:#fff; font-weight:700; cursor:pointer; }
        .error { margin-top:12px; background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; border-radius:8px; padding:10px; font-weight:600; }
        .success { margin-top:12px; background:#dcfce7; color:#166534; border:1px solid #86efac; border-radius:8px; padding:10px; font-weight:600; }
    </style>
</head>
<body>
    <form class="card" method="POST" action="{{ route('login.post') }}">
        @csrf
        <h1 class="title">ArtisanGroup</h1>
        <p class="muted">Sign in using your email or username.</p>

        <label class="label" for="login">Email or Username</label>
        <input class="input" id="login" name="login" value="{{ old('login') }}" required>

        <label class="label" for="password">Password</label>
        <input class="input" id="password" name="password" type="password" required>

        <button class="btn" type="submit">Login</button>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif
    </form>
</body>
</html>
