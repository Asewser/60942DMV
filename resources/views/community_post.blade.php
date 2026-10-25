<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
    <h2>{{$community_post ? "сообщение ".$community_post->id : "Неверный id"}}</h2>
    @if($community_post)
    <table border = "1">
        <thead>
            <td>id</td>
            <td>Пользователь</td>
            <td>Сообщество</td>
            <td>Текст</td>  
        </thead>
        <tr>
            <td>{{$community_post->id}}</td>
            <td>{{$community_post->users->name}}</td>
            <td>{{$community_post->communities->name}}</td>
            <td>{{$community_post->text}}</td>  
        </tr>
    </table>
    @endif
</body>
</html>