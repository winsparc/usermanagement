<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
</head>
<body>
<h2>All Users</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<a href="/users/create">+ Add User</a>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th>
        
        <th>Salary</th>
        <th>Actions</th>
    </tr>
    @foreach($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->salary->amount ?? 'N/A' }}</td>
        <td>
            <a href="/users/edit/{{ $user->id }}">Edit</a> |
            <a href="/users/delete/{{ $user->id }}" onclick="return confirm('Delete this user?')">Delete</a>
        </td>
    </tr>
    @endforeach
</table>
</body>
</html>
