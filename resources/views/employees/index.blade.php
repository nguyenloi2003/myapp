@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2>Danh sách Nhân viên</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('employees.create') }}" class="btn btn-success">Thêm nhân viên mới</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('employees.index') }}" method="GET" class="row g-3">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo mã, họ tên hoặc phòng ban..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Mã NV</th>
                <th>Họ tên</th>
                <th>Phòng ban</th>
                <th>Chức vụ</th>
                <th>SĐT</th>
                <th>Ngày vào làm</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $employee)
                <tr>
                    <td>{{ $employee->employee_code }}</td>
                    <td>{{ $employee->full_name }}</td>
                    <td>{{ $employee->department }}</td>
                    <td>{{ $employee->position }}</td>
                    <td>{{ $employee->phone }}</td>
                    <td>{{ $employee->join_date }}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-info text-white">Xem</a>
                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-warning">Sửa</a>
                            <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xoá?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Xoá</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Không tìm thấy nhân viên nào.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $employees->appends(request()->input())->links('pagination::bootstrap-5') }}
</div>
@endsection
