@extends('layout')
@section('content')
<div class="row justify-content-center">
    <div class="col-4">
        <form method="post" action="{{ url('user/update/'.$user->id) }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Редактирование пользователя</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                    id="name" name="name" aria-describedby="nameHelp"
                    value="{{ old('name', $user->name) }}">
                <div id="nameHelp" class="form-text">Имя</div>
                @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Почта</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                    id="email" name="email" aria-describedby="emailHelp"
                    value="{{ old('email', $user->email) }}">
                <div id="emailHelp" class="form-text">Почта</div>
                @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                    id="password" name="password" aria-describedby="passwordHelp"
                    value="{{ old('password', $user->password) }}">
                <div id="passwordHelp" class="form-text">Пароль</div>
                @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Сохранить</button>
        </form>
    </div>
</div>
@endsection