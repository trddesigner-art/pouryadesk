@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto py-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold">💸 لیست هزینه‌ها</h2>
            <a href="{{ route('expenses.create') }}" class="btn-main mb-4">
                ➕ هزینه جدید
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border text-sm text-center">
            <thead class="bg-gray-100">
                <tr>
                    <th>ردیف</th>
                    <th>عنوان هزینه</th>
                    <th>مبلغ</th>
                    <th>توضیحات</th>
                    <th>تاریخ</th> {{-- ستون جدید --}}
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($expenses as $expense)
                    <tr class="border-t">
                        <td>{{ $expense->id }}</td>
                        <td>{{ $expense->title }}</td>
                        <td>{{ number_format($expense->amount) }} تومان</td>
                        <td>{{ $expense->description ?? '-' }}</td>
                        <td>
                            @if($expense->expense_date)
                                {{ \Morilog\Jalali\Jalalian::fromDateTime($expense->expense_date)->format('Y/m/d') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('expenses.edit', $expense) }}" class="text-blue-600">✏️</a>
                            <form action="{{ route('expenses.destroy', $expense) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('آیا مطمئن هستید؟')" class="text-red-600">🗑️</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">هیچ هزینه‌ای ثبت نشده است.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
