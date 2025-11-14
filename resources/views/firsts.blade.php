{{-- ❌ این تگ‌ها رو حذف کنید --}}
{{--
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Firsts</title>
    <style>
        body{
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }
    </style>
</head>
<body>
--}}

{{-- ✅ فقط اینها رو نگه دارید --}}
@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('data.create') }}" class="btn btn-primary">ایجاد داده جدید</a>

    <h1>Hello and Welcome</h1>

    <h2>لیست داده‌ها</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($data->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>نام</th>
                    <th>ایمیل</th>
                    <th>توضیحات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->discription }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">
            هیچ داده‌ای وجود ندارد. <a href="{{ route('data.create') }}">ایجاد داده جدید</a>
        </div>
    @endif
</div>
@endsection


