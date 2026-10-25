<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
    <h2>{{$user ? "Пользователь ".$user->name : "Неверный id"}}</h2>
    @if($user)
    <table border = "1">
        <thead>
            <td>id</td>
            <td>Имя</td>  
        </thead>
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
        </tr>
    </table>

    <h2>{{"Сообщения пользователя ".$user->name }}</h2>
    <table border = "1">
        <thead>
            <td>id</td>
            <td>Отправитель</td>
            <td>Получатель</td>
            <td>Содержимое</td>
            <td>Приватность</td>
            <td>Время</td>  
        </thead>
        @foreach($user->messages as $message)
        <tr>
            <td>{{ $message->id }}</td>
            <td>{{ $message->from->name }}</td>
            <td>{{ $message->to->name }}</td>
            <td>{{ $message->text }}</td>
            <td>{{ $message->private }}</td>
            <td>{{ $message->time }}</td>

        </tr>
        @endforeach
    </table>

    <h2>{{"Друзья пользователя ".$user->name }}</h2>
    <table border = "1">
        <thead>
            <td>id</td>
            <td>Имя</td>
            <td>Дата</td>
        </thead>
        @foreach($user->friends->merge($user->friendsOf) as $friend)
        <tr>
            <td>{{ $friend->id }}</td>
            <td>{{ $friend->name }}</td>
            <td>{{ $friend->pivot->start_date }}</td>
        </tr>
        @endforeach
    </table>

    <h2>{{"Сообщества пользователя ".$user->name }}</h2>
    <table border = "1">
        <thead>
            <td>id</td>
            <td>Группа</td>
        </thead>
        @foreach($user->communities as $community)
        <tr>
            <td>{{ $community->id }}</td>
            <td>{{ $community->name }}</td>
        </tr>
        @endforeach
    </table>

    <h2>{{"Посты пользователя ".$user->name }}</h2>
    <table border = "1">
        <thead>
            <td>id</td>
            <td>Группа</td>
            <td>Содержимое</td>
        </thead>
        @foreach($user->posts as $post)
        <tr>
            <td>{{ $post->id }}</td>
            <td>{{ $post->communities->name }}</td>
            <td>{{ $post->text }}</td>
        </tr>
        @endforeach
    </table>

    @endif
</body>
</html>