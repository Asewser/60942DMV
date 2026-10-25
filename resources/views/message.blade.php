<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
    <h2>{{$message ? "Сообщество ".$message->name : "Неверный id"}}</h2>
    @if($message)
    <table border = "1">
        <thead>
            <td>id</td>
            <td>Отправитель</td>
            <td>Получатель</td>
            <td>Текст</td>
            <td>Приватность</td>
            <td>Время</td>  
        </thead>
        <tr>
            <td>{{$message->id}}</td>
            <td>{{$message->from->name}}</td>
            <td>{{$message->to->name}}</td>
            <td>{{$message->text}}</td>
            <td>{{$message->private}}</td>
            <td>{{$message->time}}</td>  
        </tr>
    </table>
    @endif
</body>
</html>