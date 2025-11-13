<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
<h2>Welcome to Dashboard, {{ Auth::user()->name }} 👋</h2>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<p>Your email: {{ Auth::user()->email }}</p>

<a href="/users">Manage Users</a> | 
<a href="/logout">Logout</a>
</body>
</html>
