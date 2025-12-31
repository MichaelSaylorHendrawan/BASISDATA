<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit User</title>
</head>
<body>
    <h1>Edit User</h1>

    @if(session('status'))
        <div style="color:green">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div style="color:red">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('editor.update', $user->id) }}">
        @csrf
        @method('PUT')
        <div>
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required />
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required />
        </div>
        <div>
            <label>Role</label>
            <input type="text" readonly value="{{ $user->role ?? '-' }}" />
        </div>
        <div>
            <button type="submit">Save</button>
            <a href="{{ route('editor.index') }}">Cancel</a>
        </div>
    </form>

    <form action="{{ route('logout') }}" method="POST" style="display:inline">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>