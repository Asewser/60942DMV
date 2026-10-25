<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
    <h2>Список сообществ:</h2>
    <table border = "1">
        <thead>
            <td>id</td>
            <td>Имя</td>  
        </thead>
    @foreach($communities as $community)
        <tr>
            <td>{{ $community->id }}</td>
            <td>{{ $community->name }}</td>
        </tr>
    @endforeach
    </table>
</body>
</html>