<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
    <h2>Список пользователей:</h2>
    <table border = "1">
        <thead>
            <td>id</td>
            <td>Имя</td>
            <td>Действия</td>
        </thead>
    @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td><a href="{{ url('user/destroy/'.$user->id)}}">Удалить</a>
                <a href="{{ url('user/edit/'.$user->id)}}">Редактировать</a>
            </td>
        </tr>
    @endforeach
    </table>
    {{ $users->links() }}
</body>
</html>