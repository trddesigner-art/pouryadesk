@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto mt-6">
        <h2 class="text-xl font-semibold mb-4">✏️ ویرایش بانک</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="text-sm list-disc pr-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('banks.update', $bank) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block mb-1 font-medium">نام بانک</label>
                <input type="text" name="name" id="name" value="{{ old('name', $bank->name) }}"
                    class="form-input w-full">
            </div>

            <div>
                <label for="account_number" class="block mb-1 font-medium">شماره حساب</label>
                <input type="text" name="account_number" id="account_number" value="{{ old('account_number', $bank->account_number) }}"
                    class="form-input w-full">
            </div>

            <div>
                <label for="description" class="block mb-1 font-medium">توضیحات</label>
                <textarea name="description" id="description" rows="3"
                    class="form-input w-full">{{ old('description', $bank->description) }}</textarea>
            </div>

            <div class="text-left">
                <button type="submit" class="btn-main">💾 ذخیره تغییرات</button>
                <a href="{{ route('banks.index') }}" class="btn-secondary">بازگشت</a>
            </div>
        </form>
    </div>
@endsection
