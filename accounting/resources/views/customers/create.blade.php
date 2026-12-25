@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto mt-4 p-4 bg-white shadow rounded">
        <h2 class="text-lg mb-4 fw-bold">➕ افزودن مشتری جدید</h2>

        <form action="{{ route('customers.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">نام مشتری</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">شماره تماس</label>
                <input type="text" name="phone" id="phone" class="form-control">
            </div>

            <!-- <div class="mb-3">
                <label for="email" class="form-label">ایمیل (اختیاری)</label>
                <input type="email" name="email" id="email" class="form-control">
            </div> -->

            <div class="mb-3">
                <label for="address" class="form-label">آدرس (اختیاری)</label>
                <textarea name="address" id="address" class="form-control" rows="3"></textarea>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn-main">
                    <i class="bi bi-check-lg ms-1"></i> ثبت مشتری
                </button>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-right ms-1"></i> بازگشت
                </a>
            </div>
        </form>
    </div>
@endsection
