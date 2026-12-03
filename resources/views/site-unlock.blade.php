<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Protected</title>
    <style>
        body{margin:0;min-height:100vh;display:grid;place-items:center;background:#096fab;font-family:sans-serif}
        form{width:min(90vw,360px);padding:2rem;border-radius:10px;background:#fff}
        input,button{width:100%;padding:.8rem;margin-top:1rem;font-size:1rem;box-sizing:border-box}
        button{border:0;background:#096fab;color:#fff;cursor:pointer}
        p{margin:.75rem 0 0;color:#c00}
    </style>
</head>
<body>
    <form method="POST" action="{{ route('site.unlock.check') }}">
        @csrf
        <h2 style="margin:0">Enter Password</h2>
        <input type="password" name="password" placeholder="Password" autofocus required>
        @error('password')<p>{{ $message }}</p>@enderror
        <button type="submit">Open Site</button>
    </form>
</body>
</html>