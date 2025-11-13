<!DOCTYPE html>
<html>
<head>
    <title>{{ isset($user) ? 'Edit User' : 'Add User' }}</title>
</head>
<body>
<h2>{{ isset($user) ? 'Edit User' : 'Add New User' }}</h2>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ isset($user) ? url('/users/update/' . $user->id) : url('/users/store') }}" enctype="multipart/form-data">
    @csrf

    <label>Name:</label>
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}"><br><br>

    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"><br><br>

    @if(!isset($user))
        <label>Password:</label>
        <input type="password" name="password"><br><br>
    @endif


    <label>Profile Image:</label>
    <input type="file" name="image" accept="image/*"><br><br>

    @if(isset($user) && $user->image)
        <img src="{{ asset('storage/' . $user->image) }}" width="100" alt="User Image"><br><br>
    @endif

    <button type="submit">{{ isset($user) ? 'Update' : 'Save' }}</button>
</form>

<a href="/users">Back</a>
</body>
</html>
