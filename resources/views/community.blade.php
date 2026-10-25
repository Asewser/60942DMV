<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
    <h2>{{$community ? "Сообщество ".$community->name : "Неверный id"}}</h2>
    @if($community)
    <table border = "1">
        <thead>
            <td>id</td>
            <td>Имя</td>  
        </thead>
        <tr>
            <td>{{ $community->id }}</td>
            <td>{{ $community->name }}</td>
        </tr>
    </table>

    <h2>{{"Участники группы " .$community->name}}</h2>
    <table border = "1">
        <thead>
            <td>id</td>
            <td>Имя</td>  
        </thead>
        @foreach($community->users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
        </tr>
        @endforeach
    </table>

    @endif
</body>
</html>