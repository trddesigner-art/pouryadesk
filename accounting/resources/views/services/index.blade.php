@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto py-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold">🛠️ لیست خدمات</h2>
            <a href="{{ route('services.create') }}" class="btn-main mb-3">
               <i class="bi bi-plus ms-1"></i> خدمات جدید
            </a>

        </div>

        <table class="w-full border text-sm text-center">
            <thead class="bg-gray-100">
                <tr>
                    <th>#</th>
                    <th>نام خدمت</th>
                    <th>توضیحات</th>
                    <th>قیمت (تومان)</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr class="border-t">
                        <td>{{ $service->id }}</td>
                        <td>{{ $service->title }}</td>
                        <td>{{ $service->description ?? '-' }}</td>
                        <td>{{ number_format($service->price) }}</td>
                        <td class="space-x-2">
                            <a href="{{ route('services.edit', $service) }}" class="text-blue-600">✏️</a>
                            <form action="{{ route('services.destroy', $service) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('آیا مطمئن هستید؟')" class="text-red-600">🗑️</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">هیچ خدمتی ثبت نشده است.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
