@extends('layouts.admin')
@section('content')
<div class="py-5">
    <a href="{{ url('categories/create') }}" class="btn btn-secondary mb-3">أضف صنف جديد</a>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">اسم الصنف</th>
                <th scope="col">عدد المنتجات</th>
                <th scope="col">الأحداث</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
            <tr>
                <th scope="row">{{ $categories->firstItem() + $loop->index }}</th>
                <td>{{ $category->name }}</td>
                <td>{{ $category->products_count }}</td>
                <td>
                    <a href="{{ url('categories/delete/'.$category->id) }}" class="btn btn-danger">حذف</a>
                    <a href="{{ url('categories/edit/'.$category->id) }}" class="btn btn-info">تعديل</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $categories->links() }}
</div>
@endsection
