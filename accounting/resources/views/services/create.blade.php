@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto mt-4 p-4 bg-white shadow rounded">
        <h2 class="text-lg mb-4 fw-bold">➕ ایجاد خدمت جدید</h2>

        <form action="{{ route('services.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">عنوان خدمت</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>

            
            <div class="mb-4">
                <label for="price" class="form-label">قیمت (تومان)</label>
                <input type="number" name="price" id="price" class="form-control" required>
            </div>


            <div class="mb-3">
                <label for="description" class="form-label">توضیحات (اختیاری)</label>
                <textarea name="description" id="description" class="form-control" rows="3"></textarea>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn-main">
                    <i class="bi bi-check-lg ms-1"></i> ثبت خدمت
                </button>
                <a href="{{ route('services.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-right ms-1"></i> بازگشت
                </a>
            </div>
        </form>
    </div>
@endsection
