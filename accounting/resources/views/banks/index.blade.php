@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto py-6 px-4">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold">🏦 لیست بانک‌ها</h2>
            <a href="{{ route('banks.create') }}" class="btn-main mb-3">
                <i class="bi bi-plus ms-1"></i> بانک جدید
            </a>
        </div>

        <table class="w-full border text-sm text-center">
            <thead class="bg-gray-100">
                <tr>
                    <th>#</th>
                    <th>نام بانک</th>
                    <th>شماره حساب / شبا</th>
                    <th>توضیحات</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($banks as $bank)
                    <tr class="border-t">
                        <td>{{ $bank->id }}</td>
                        <td>{{ $bank->name }}</td>
                        <td>{{ $bank->account_number }}</td>
                        <td>{{ $bank->description ?? '-' }}</td>
                        <td class="space-x-2">
                            <a href="{{ route('banks.edit', $bank) }}" class="text-blue-600">✏️</a>
                            <form action="{{ route('banks.destroy', $bank) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('آیا مطمئن هستید؟')" class="text-red-600">🗑️</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">هیچ بانکی ثبت نشده است.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
