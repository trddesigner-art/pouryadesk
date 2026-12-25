@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto mt-4 p-4 bg-white shadow rounded">

        <h2 class="text-lg mb-4 fw-bold">➖ ثبت هزینه جدید</h2>

        {{-- نمایش خطاها --}}
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- فرم ثبت هزینه --}}
        <form action="{{ route('expenses.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">عنوان هزینه</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="amount" class="form-label">مبلغ (تومان)</label>
                <input type="number" name="amount" id="amount" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="expense_date" class="form-label">تاریخ هزینه</label>
<input type="text" name="expense_date" id="expense_date" class="form-control" required value="{{ \Hekmatinasser\Verta\Verta::now()->format('Y/m/d') }}">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">توضیحات (اختیاری)</label>
                <textarea name="description" id="description" class="form-control" rows="3"></textarea>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn-main">
                    <i class="bi bi-check-lg ms-1"></i> ثبت هزینه
                </button>
                <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-right ms-1"></i> بازگشت
                </a>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    {{-- CSS و JS مورد نیاز برای تقویم شمسی --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/css/persian-datepicker.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/persian-date@1.0.6/dist/persian-date.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/js/persian-datepicker.min.js"></script>

<script>
    $(document).ready(function () {
        $("#expense_date").persianDatepicker({
            format: 'YYYY/MM/DD',
            autoClose: true,
            initialValueType: 'persian',
            initialValue: true,
        });
    });
</script>

@endsection
