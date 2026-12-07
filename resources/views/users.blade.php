@extends('layout')
@section('content')
<div class="container">
    <label for="name" class="form-label">Список пользователей:</label>
    <table class="table table-bordered border-primary">
        <thead>
            <tr>
                <th style="width: 10%">id</th>
                <th scope="col">Имя</th>
                <th style="width: 30%">Действия</th>
            </tr>
        </thead>
    @foreach($users as $user)
        <tbody>
        <tr>
            <td>{{$user->id}}</td>
            <td>{{$user->name}}</td>
            <td><a href="{{ url('user/destroy/'.$user->id)}}">Удалить</a>
                <a href="{{ url('user/edit/'.$user->id)}}">Редактировать</a>
            </td>
        </tr>
        </tbody>
    @endforeach
    </table>
    {{ $users->links() }}
</div>

@endsection