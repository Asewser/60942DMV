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
        </thead>
    @foreach($messages as $message)
        <tr>
            <td>{{$message->id}}</td>
            <td>{{$message->from->name}}</td>
            <td>{{$message->to->name}}</td>
            <td>{{$message->text}}</td>
            <td>{{$message->private}}</td>
            <td>{{$message->time}}</td>  
        </tr>
    @endforeach
    </table>
</body>
</html>