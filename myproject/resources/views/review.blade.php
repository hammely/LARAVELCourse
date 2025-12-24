@extends('layout')

@section('title')Отзывы@endsection

@section('main_content')
    <h1>Форма добавления отзыва</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="/review/check">
        @csrf
        <input type="email" name="email" id="email" placeholder="Введите email" class="form-control"><br>
        <input type="text" name="subject" id="subject" placeholder="Введите отзыв" class="form-control"><br>
        <textarea name="message" id="message" placeholder="Введите сообщение" class="form-control"></textarea><br>
        <button type="submit" class="btn btn-secondary rounded-pill px-3">Отправить</button>
    </form>
    <br>
    <h1>Все отзывы</h1>
    @foreach($reviews as $el)
    <div class="p-3 mb-2 rounded-lg bg-white bg-opacity-90 shadow">
        <h4 class="font-medium text-gray-900 mb-1">{{ $el->subject }}</h4>
        <p class="text-gray-700 mb-2">{{ $el->message }}</p>
        <div class="text-sm text-gray-400">{{ $el->email }}</div>
    </div>
    @endforeach
@endsection