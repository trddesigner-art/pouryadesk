@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto mt-4 p-4 bg-white shadow rounded">
        <h2 class="text-lg mb-4 fw-bold">✏️ ویرایش خدمت</h2>

        <form action="{{ route('services.update', $service->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">عنوان خدمت</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $service->title) }}" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">قیمت (تومان)</label>
                <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $service->price) }}" required>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn-main">
                    <i class="bi bi-check-lg ms-1"></i> ذخیره تغییرات
                </button>
                <a href="{{ route('services.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-right ms-1"></i> بازگشت
                </a>
            </div>
        </form>
    </div>
@endsection
