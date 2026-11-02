<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
    <style> .is-invalid { color: red; } </style>
</head>
<body>
    <h2>Добавление сообщения</h2>
    <form method="post" action="{{ url('message') }}">
        @csrf

        <label>Отправитель</label>
        <select name="from_id" value="{{ old('from_id') }}">
            <option style="...">Выберете отправителя</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}"
                        @if(old('from_id') == $user->id) selected
                        @endif>{{ $user->name }}
                    </option>
                @endforeach
        </select>
        @error('from_id')
            <div class="is-invalid">{{ $message }}</div>
        @enderror
    <br>

        <label>Получатель</label>
        <select name="to_id" value="{{ old('to_id') }}">
            <option style="...">Выберете получателя</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}"
                        @if(old('to_id') == $user->id) selected
                        @endif>{{ $user->name }}
                    </option>
                @endforeach
        </select>
        @error('to_id')
            <div class="is-invalid">{{ $message }}</div>
        @enderror
    <br>
        <label>Текст</label><br>
        <textarea name="text" rows="4" cols="40">{{ old('text') }}</textarea>
        @error('text')
            <div class="is-invalid">{{ $message }}</div>
        @enderror
        <br>

        <label>
            <input type="hidden" name="private" value="0">
            <input type="checkbox" name="private" value="1" @checked(old('private', 1))>
            Приватное
        </label>
        @error('private')
            <div class="is-invalid">{{ $message }}</div>
        @enderror
        <br>

        <input type="submit" value="Отправить">
    </form>
</body>
</html>