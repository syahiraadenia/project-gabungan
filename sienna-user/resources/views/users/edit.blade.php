<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama:</label><br>
    <input type="text" name="name" value="{{ $user->name }}"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="{{ $user->email }}"><br><br>

    <label>Password Baru (opsional):</label><br>
    <input type="password" name="password" placeholder="Kosongkan jika tidak diganti"><br><br>

    <button type="submit">Update</button>
</form>
