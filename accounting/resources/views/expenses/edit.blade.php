@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-6">
    <h2 class="text-xl font-semibold mb-4">✏️ ویرایش هزینه</h2>

    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('expenses.update', $expense) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">عنوان هزینه</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $expense->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">مبلغ (تومان)</label>
            <input type="number" step="0.01" name="amount" id="amount" class="form-control" value="{{ old('amount', $expense->amount) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">توضیحات</label>
            <textarea name="description" id="description" class="form-control">{{ old('description', $expense->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="expense_date" class="form-label">تاریخ هزینه (شمسی)</label>
            <input type="text" name="expense_date" id="expense_date" class="form-control"
                   value="{{ old('expense_date', \Morilog\Jalali\Jalalian::fromDateTime($expense->expense_date)->format('Y/m/d')) }}">
        </div>

        <button class="btn btn-success">ذخیره تغییرات</button>
    </form>
</div>
@endsection
