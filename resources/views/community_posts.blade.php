<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
    <h2>Список постов в сообществах:</h2>
    <table border = "1">
        <thead>
            <td>id</td>
            <td>Пользователь</td>
            <td>Сообщество</td>
            <td>Текст</td>  
        </thead>
    @foreach($community_posts as $community_post)
        <tr>
            <td>{{$community_post->id}}</td>
            <td>{{$community_post->users->name}}</td>
            <td>{{$community_post->communities->name}}</td>
            <td>{{$community_post->text}}</td>  
        </tr>
    @endforeach
    </table>
</body>
</html>