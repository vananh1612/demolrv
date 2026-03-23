<!DOCTYPE html>
<html>

<head>
    <title>Danh sách Users</title>
</head>

<body>

    <h1>Danh sách Users</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>

        @foreach($users as $user)
        <tr>
            <td>{{ $user['id'] }}</td>
            <td>{{ $user['name'] }}</td>
            <td>{{ $user['email'] }}</td>

            <td>

                <a href="{{ url('/users/edit/'.$user['id']) }}">
                    <button>Sửa</button>
                </a>

                <form action="{{ url('/users/delete/'.$user['id']) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')

                    <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa?')">
                        Xóa
                    </button>
                </form>
            </td>

        </tr>
        @endforeach

    </table>

</body>

</html>