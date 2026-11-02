<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
    <style> .is-invalid { color: red;} </style>
</head>
<body>
    <h2>Редактирование пользователя</h2>
    <form method="post" action={{ url('user/update/'.$user->id) }}>
        @csrf
        <label>Имя</label>
        <input type="text" name="name" value="@if (old('name')) {{ old('name') }} @else {{ $user->name }} @endif">
        @error('name')
        <div class="is-invalid">{{ $message }}</div>
        @enderror
        <label>Почта</label>
        <input type="text" name="email" value="@if (old('email')) {{ old('email') }} @else {{ $user->email }} @endif">
        @error('email')
        <div class="is-invalid">{{ $message }}</div>
        @enderror
        <label>Пароль</label>
        <input type="text" name="password" value="@if (old('password')) {{ old('password') }} @else {{ $user->password }} @endif">
        @error('password')
        <div class="is-invalid">{{ $message }}</div>
        @enderror
    <br>
        <input type="submit">

</body>
</html>