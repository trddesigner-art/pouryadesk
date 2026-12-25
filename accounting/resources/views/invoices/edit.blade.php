@extends('layouts.app')

@section('content')
<div class="container">
    {{-- پیام موفقیت --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- فرم ویرایش فاکتور --}}
    <div class="card mb-4">
        <div class="card-header">
            <strong>✏️ ویرایش فاکتور شماره {{ $invoice->id }}</strong>
        </div>
        <div class="card-body">
            <form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row align-items-end">
                    {{-- مشتری --}}
                    <div class="col-md-4 mb-3">
                        <label for="customer_id" class="form-label">مشتری</label>
                        <select name="customer_id" id="customer_id" class="form-select" required>
                            <option value="">انتخاب مشتری</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ $invoice->customer_id == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- توضیحات --}}
                    <div class="col-md-8 mb-3">
                        <label for="description" class="form-label">توضیحات</label>
                        <input type="text" name="description" id="description" class="form-control" value="{{ $invoice->description }}">
                    </div>
                </div>

                {{-- تاریخ فاکتور --}}
@php
    use Morilog\Jalali\Jalalian;
    use Carbon\Carbon;

    // اگر مقدار تاریخ موجود بود و معتبر بود، از آن استفاده کن
    try {
        $miladiDate = $invoice->invoice_date ? Carbon::parse($invoice->invoice_date) : Carbon::now();
        $jalaliDate = Jalalian::fromCarbon($miladiDate)->format('Y/m/d');
    } catch (\Exception $e) {
        // در صورت خطا، تاریخ امروز را نشان بده
        $jalaliDate = Jalalian::now()->format('Y/m/d');
    }
@endphp

<div class="col-md-4 mb-3">
    <label for="invoice_date" class="form-label">تاریخ فاکتور</label>
    <input type="text" name="invoice_date" id="invoice_date" value="{{ $jalaliDate }}" class="form-control" required>
</div>


<div class="col-md-4 mb-3">
    <label for="invoice_date" class="form-label">تاریخ فاکتور</label>
    <input type="text" name="invoice_date" id="invoice_date" value="{{ $jalaliDate }}" class="form-control" required>
</div>



                {{-- خدمات داینامیک --}}
                <div id="services-container">
                    @foreach ($invoice->services as $service)
                        <div class="row align-items-end mb-3 service-item">
                            {{-- شناسه خدمت --}}
                            <input type="hidden" name="existing_service_ids[]" value="{{ $service->id }}">

                            <div class="col-md-4">
                                <label class="form-label">خدمت</label>
                                <select name="services[]" class="form-select" required>
                                    <option value="">انتخاب خدمت</option>
                                    @foreach ($services as $srv)
                                        <option value="{{ $srv->id }}" {{ $srv->id == $service->id ? 'selected' : '' }}>
                                            {{ $srv->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">تعداد</label>
                                <input type="number" name="quantities[]" class="form-control" min="1" value="{{ $service->pivot->quantity }}" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">قیمت واحد</label>
                                <input type="number" name="prices[]" class="form-control" min="0" value="{{ $service->pivot->price }}" required>
                            </div>

                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger remove-service mt-4">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- انتخاب بانک --}}
                <div class="form-group mt-3">
                    <label for="bank_id" class="form-label">انتخاب بانک:</label>
                    <select name="bank_id" id="bank_id" class="form-control" required>
                        <option value="">انتخاب کنید</option>
                        @foreach ($banks as $bank)
                            <option value="{{ $bank->id }}" {{ $invoice->bank_id == $bank->id ? 'selected' : '' }}>
                                {{ $bank->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- دکمه افزودن خدمت --}}
                <button type="button" class="btn btn-sm btn-outline-primary mb-3" id="add-service">
                    ➕ خدمات دیگر
                </button>

                {{-- دکمه ذخیره --}}
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const addButton = document.getElementById('add-service');
    const container = document.querySelector('#services-container');

    if (addButton && container) {
        addButton.addEventListener('click', function () {
            const original = container.querySelector('.service-item');
            if (!original) return;

            const item = original.cloneNode(true);

            // پاک کردن مقدارهای ورودی
            item.querySelector('select').value = '';
            item.querySelector('input[name="quantities[]"]').value = 1;
            item.querySelector('input[name="prices[]"]').value = 0;

            // حذف شناسه خدمت قبلی
            const existingId = item.querySelector('input[name="existing_service_ids[]"]');
            if (existingId) existingId.remove();

            container.appendChild(item);
        });
    }

    // دکمه حذف خدمت
    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-service')) {
            const item = e.target.closest('.service-item');
            const hiddenInput = item.querySelector('input[name="existing_service_ids[]"]');
            if (hiddenInput) {
                const serviceId = hiddenInput.value;
                const deleteInput = document.createElement('input');
                deleteInput.type = 'hidden';
                deleteInput.name = 'services_to_delete[]';
                deleteInput.value = serviceId;
                document.querySelector('form').appendChild(deleteInput);
            }
            item.remove();
        }
    });

});
</script>

<!-- Persian Datepicker -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/css/persian-datepicker.min.css" />
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/persian-date@1.1.0/dist/persian-date.js"></script>
<script src="https://cdn.jsdelivr.net/npm/persian-datepicker@1.2.0/dist/js/persian-datepicker.js"></script>

<script>
    $(document).ready(function() {
        $("#invoice_date").persianDatepicker({
            format: 'YYYY/MM/DD',
            autoClose: true,
            calendar: { persian: { locale: 'fa' } }
        });
    });
</script>
@endsection
