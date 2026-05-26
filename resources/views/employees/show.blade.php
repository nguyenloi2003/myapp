@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Chi tiết nhân viên: {{ $employee->full_name }}</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Mã nhân viên</th>
                        <td>{{ $employee->employee_code }}</td>
                    </tr>
                    <tr>
                        <th>Họ tên</th>
                        <td>{{ $employee->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $employee->email }}</td>
                    </tr>
                    <tr>
                        <th>Số điện thoại</th>
                        <td>{{ $employee->phone }}</td>
                    </tr>
                    <tr>
                        <th>Phòng ban</th>
                        <td>{{ $employee->department }}</td>
                    </tr>
                    <tr>
                        <th>Chức vụ</th>
                        <td>{{ $employee->position }}</td>
                    </tr>
                    <tr>
                        <th>Lương</th>
                        <td>{{ number_format($employee->salary, 0, ',', '.') }} VNĐ</td>
                    </tr>
                    <tr>
                        <th>Ngày vào làm</th>
                        <td>{{ $employee->join_date }}</td>
                    </tr>
                </table>

                <div class="text-end">
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Quay lại</a>
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning">Sửa</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
