<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
    <style> .is-invalid {color: red;;} </style>
</head>
<body>
    <h2>Добавление пользователя</h2>
    <form method="post" action={{ url('user') }}>
        @csrf
        <label>Имя пользователя</label>
        <input type="text" name="name" value="{{ old('name') }}"/>
        @error('name')
        <div class="is-invalid">{{ $message }}</div>
        @enderror
    <br>
        <label>Почта</label>
        <input type="text" name="email" value="{{ old('email') }}"/>
    <br>
        <label>Пароль</label>
        <input type="text" name="password" value="{{ old('password') }}">
    <input type="submit">
    </form>
</body>
</html>
