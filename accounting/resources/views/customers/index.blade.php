@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto py-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold">📋 لیست مشتریان</h2>
            <a href="{{ route('customers.create') }}" class="btn-main mb-3">
                ➕ افزودن مشتری
                
            </a>
            
            <form method="GET" action="{{ route('customers.index') }}" class="mb-4 flex items-center gap-2">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="جستجو بر اساس نام یا شماره تلفن"
           class="border rounded px-3 py-1 w-64">

    <button type="submit" class="btn-main px-4 py-1">
        🔍 جستجو
    </button>

    @if(request('search'))
        <a href="{{ route('customers.index') }}" class="text-sm text-gray-500 underline">نمایش همه</a>
    @endif
</form>

            
        </div>

        <table class="w-full border text-sm text-center">
            <thead class="bg-gray-100">
                <tr>
                    <th>#</th>
                    <th>نام</th>
                    <th>ایمیل</th>
                    <th>تلفن</th>
                    <th>آدرس</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                <tr>
                    <td>{{ $customer->id }}</td>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->email ?? '-' }}</td>
                    <td>{{ $customer->phone ?? '-' }}</td>
                    <td>{{ $customer->address ?? '-' }}</td>
                    <td>
                        <a href="{{ route('customers.edit', $customer) }}" class="text-blue-500">✏️</a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                                <button onclick="return confirm('آیا مطمئن هستید؟')" class="text-red-600">🗑️</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
