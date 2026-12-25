@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto py-6 px-4">
        <h2 class="text-xl font-semibold mb-4">➕ ایجاد بانک جدید</h2>

        <form action="{{ route('banks.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block mb-1 font-medium">نام بانک</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                       class="form-input w-full" required>
            </div>

            <div>
                <label for="account_number" class="block mb-1 font-medium">شماره حساب / شبا</label>
                <input type="text" name="account_number" id="account_number" value="{{ old('account_number') }}"
                       class="form-input w-full">
            </div>

            <div>
                <label for="description" class="block mb-1 font-medium">توضیحات (اختیاری)</label>
                <textarea name="description" id="description" rows="3"
                          class="form-textarea w-full">{{ old('description') }}</textarea>
            </div>

            <div>
                <button type="submit" class="btn-main">ثبت بانک</button>
                <a href="{{ route('banks.index') }}" class="btn-secondary">بازگشت</a>
            </div>
        </form>
    </div>
@endsection
