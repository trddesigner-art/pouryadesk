@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-6 px-4">

    {{-- پیام موفقیت --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- فرم ثبت فاکتور جدید --}}
    <div class="card mb-6">
        <div class="card-header">
            <strong>➕ ثبت فاکتور جدید</strong>
        </div>
        <div class="card-body">
            <form action="{{ route('invoices.store') }}" method="POST">
                @csrf
                <div class="row align-items-end">

                    {{-- مشتری --}}
                    <div class="col-md-4 mb-3">
                        <label for="customer_id" class="form-label">مشتری</label>
                        <select name="customer_id" id="customer_id" class="form-select select2-custom" required></select>
                    </div>
{{-- تاریخ فاکتور --}}
<div class="col-md-4 mb-3">
    <label for="date" class="form-label">تاریخ فاکتور</label>
    <input type="text" name="invoice_date" id="invoice_date" class="form-control" required>
</div>
                    {{-- توضیحات --}}
                    <div class="col-md-8 mb-3">
                        <label for="description" class="form-label">توضیحات</label>
                        <input type="text" name="description" id="description" class="form-control"
                            placeholder="توضیحات اختیاری">
                    </div>
                </div>

                {{-- خدمات داینامیک --}}
                <div id="services-container">
                    <div class="row align-items-end mb-3 service-item">
                        <div class="col-md-6">
                            <label class="form-label">خدمت</label>
                            <select name="services[]" class="form-select" required>
                                <option value="">انتخاب خدمت</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">تعداد</label>
                            <input type="number" name="quantities[]" class="form-control" min="1" value="1" required>
                        </div>

                        <div class="col-md-3">
                            <button type="button" class="btn btn-danger remove-service mt-4">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-sm btn-outline-primary" id="add-service">
                    ➕ خدمات دیگر
                </button>

                {{-- دکمه ثبت --}}
                <div class="text-end mt-3">
                    <button type="submit" class="btn-main">
                        ثبت فاکتور
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- لیست فاکتورها --}}
    <div class="card">
        <div class="card-header">
            <strong>📋 لیست فاکتورها</strong>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0 text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>تاریخ</th>
                        <th>مشتری</th>
                        <th>خدمات</th>
                        <th>جمع کل</th>
                        <th>توضیحات</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->id }}</td>
                            <td>{{ \Morilog\Jalali\Jalalian::fromDateTime($invoice->invoice_date)->format('Y/m/d') }}</td>
                            <td>{{ $invoice->customer->name ?? '-' }}</td>
                            <td>
                                @foreach($invoice->services as $service)
                                    {{ $service->title }} (x{{ $service->pivot->quantity }})<br>
                                @endforeach
                            </td>
                            <td>{{ number_format($invoice->services->sum(fn($s) => $s->pivot->price * $s->pivot->quantity)) }} تومان</td>
                            <td>{{ $invoice->description }}</td>
                            <td class="space-x-2">
                                <a href="{{ route('invoices.edit', $invoice->id) }}" class="text-blue-600">✏️</a>
                                <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('آیا مطمئن هستید؟')" class="text-red-600">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">هیچ فاکتوری ثبت نشده است.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')


<!-- Persian Datepicker -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/css/persian-datepicker.min.css" />
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/persian-date@1.1.0/dist/persian-date.js"></script>
<script src="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/js/persian-datepicker.js"></script>

<script>
    $(document).ready(function() {
        // فعال‌سازی انتخابگر تاریخ
        $("#invoice_date").persianDatepicker({
            format: 'YYYY/MM/DD',
            initialValue: true, // خودش تاریخ امروز رو نشون میده
            autoClose: true,
            calendar: {
                persian: { locale: 'fa' }
            }
        });
    });
</script>






<!-- کتابخانه Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
/* 🔹 هماهنگ‌سازی استایل Select2 با Bootstrap */
.select2-container--default .select2-selection--single {
    height: 38px;
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    display: flex;
    align-items: center;
    padding-right: 8px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #212529;
    line-height: 36px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px;
}
.select2-selection__rendered {
    text-align: right;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    $('#customer_id').select2({
        placeholder: 'نام مشتری را وارد کنید...',
        minimumInputLength: 1,
        width: '100%', // 👈 عرض فیلد برابر با سایر فیلدها
        ajax: {
            url: '{{ route("customers.search") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return { term: params.term };
            },
            processResults: function(data) {
                return { results: data };
            },
            cache: true
        },
        language: {
            inputTooShort: function() {
                return "حداقل یک حرف بنویسید...";
            },
            noResults: function() {
                return "هیچ مشتری‌ای یافت نشد.";
            }
        }
    });
});
</script>



@endpush
@endsection
