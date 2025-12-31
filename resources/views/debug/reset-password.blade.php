<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password (Local Only)</title>
</head>
<body>
    <h1>Reset Password (Local Only)</h1>

    @if($errors->any())
        <div style="color:red">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('debug.reset-password.post') }}">
        @csrf
        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required />
        </div>
        <div>
            <label>New password</label>
            <input type="password" name="password" required />
        </div>
        <div>
            <button type="submit">Set Password</button>
        </div>
    </form>

    <p><a href="{{ route('login') }}">Back to login</a></p>
</body>
</html>