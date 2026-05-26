@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12 text-center">
        <div class="jumbotron bg-light p-5 rounded shadow">
            <h1 class="display-4">Chào mừng, {{ Auth::user()->name }}!</h1>
            <p class="lead">Đây là hệ thống quản lý nhân viên.</p>
            <hr class="my-4">
            <p>Bạn đã đăng nhập thành công vào hệ thống.</p>
            <a class="btn btn-primary btn-lg" href="{{ route('employees.index') }}" role="button">Quản lý nhân viên</a>
        </div>
    </div>
</div>
@endsection
