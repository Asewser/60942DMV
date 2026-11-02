<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
    <h2>Список сообщений:</h2>
    <table border = "1">
        <thead>
            <td>id</td>
            <td>Отправитель</td>
            <td>Получатель</td>
            <td>Текст</td>
            <td>Приватность</td>
            <td>Время</td>  
            <td>Дейстия</td>
        </thead>
    @foreach($messages as $message)
        <tr>
            <td>{{$message->id}}</td>
            <td>{{$message->from->name}}</td>
            <td>{{$message->to->name}}</td>
            <td>{{$message->text}}</td>
            <td>{{$message->private}}</td>
            <td>{{$message->time}}</td>  
            <td><a href="{{ url('message/destroy/'.$message->id)}}">Удалить</a>
                <a href="{{ url('message/edit/'.$message->id)}}">Редактировать</a>
            </td>
        </tr>
    @endforeach
    </table>
</body>
</html>