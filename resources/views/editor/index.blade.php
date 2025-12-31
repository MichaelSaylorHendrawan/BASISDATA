<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editor Dashboard</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; }
    </style>
</head>
<body>
    <div style="display:flex;justify-content:space-between;align-items:center;">
        <h1>Editor Dashboard</h1>
        <form action="{{ route('logout') }}" method="POST" style="margin:0">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    @if(session('status'))
        <div style="color:green">{{ session('status') }}</div>
    @endif

    <form method="GET" action="{{ route('editor.index') }}">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search name or email" />
        <button type="submit">Search</button>
        <label><input type="checkbox" name="all" value="1" {{ request('all') ? 'checked' : '' }}> Load all (no pagination)</label>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td>{{ $u->id }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->role ?? '-' }}</td>
                <td>
                    <!-- Editor can "Edit" -->
                    <a href="{{ route('editor.edit', $u->id) }}">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if(method_exists($users, 'links') && !request('all'))
        <div style="margin-top: 1em">{{ $users->links() }}</div>
    @endif
</body>
</html>