<!DOCTYPE html>
<html>
<head>
    <title>Data User</title>
</head>
<body>

    <h1>Data User</h1>

    <a href="{{ route('users.create') }}">+ Tambah User</a>
    <br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Created At</th>
            <th>Updated At</th>
            <th>Aksi</th>
        </tr>

        @foreach ($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->created_at }}</td>
            <td>{{ $user->updated_at }}</td>
            <td>
                <a href="{{ route('users.edit', $user->id) }}">Edit</a>

                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus user?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</body>
</html>
