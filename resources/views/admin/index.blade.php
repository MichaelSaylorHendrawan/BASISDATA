<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th a { text-decoration: none; }
    </style>
</head>
<body>
    <div style="display:flex;justify-content:space-between;align-items:center;">
        <h1>Admin Dashboard</h1>
        <form action="{{ route('logout') }}" method="POST" style="margin:0">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <form method="GET" action="{{ route('admin.index') }}">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search name or email" />
        <button type="submit">Search</button>
        <label><input type="checkbox" name="all" value="1" {{ request('all') ? 'checked' : '' }}> Load all (no pagination)</label>
    </form>

    <table>
        <thead>
            <tr>
                <th><a href="?sort=id&dir={{ $sort=='id' && $dir=='asc' ? 'desc' : 'asc' }}">ID</a></th>
                <th><a href="?sort=name&dir={{ $sort=='name' && $dir=='asc' ? 'desc' : 'asc' }}">Name</a></th>
                <th><a href="?sort=email&dir={{ $sort=='email' && $dir=='asc' ? 'desc' : 'asc' }}">Email</a></th>
                <th><a href="?sort=role&dir={{ $sort=='role' && $dir=='asc' ? 'desc' : 'asc' }}">Role</a></th>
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
                    <!-- View user details -->
                    <a href="{{ route('admin.show', $u->id) }}">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if(method_exists($users, 'links') && !request('all'))
        <div style="margin-top: 1em">{{ $users->links() }}</div>
    @endif

    <p><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></p>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
</body>
</html>