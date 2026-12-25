@extends('layouts.app')

@section('content')
@php use Morilog\Jalali\Jalalian; @endphp

<div class="container">
    <h2 class="mb-4">مدیریت دریافتی‌ها</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- فرم ثبت دریافتی --}}
    <div class="card mb-4">
        <div class="card-header">ثبت دریافتی جدید</div>
        <div class="card-body">
            <form action="{{ route('received-payments.store') }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-5">
                        <label for="invoice_id" class="form-label">انتخاب فاکتور (فقط فاکتورهای دارای مانده)</label>
                        @if($invoices->isEmpty())
                            <select class="form-control" disabled>
                                <option>فاکتوری برای دریافت موجود نیست</option>
                            </select>
                        @else
                            <select id="invoice_id" name="invoice_id" class="form-control" required>
                                <option value="">-- انتخاب کنید --</option>
                                @foreach($invoices as $invoice)
                                    <option value="{{ $invoice->id }}"
                                            data-amount="{{ $invoice->outstanding }}">
                                        فاکتور #{{ $invoice->id }}
                                        @if(optional($invoice->customer)->name)
                                            - {{ $invoice->customer->name }}
                                        @endif
                                        | کل: {{ number_format($invoice->total ?? $invoice->total_amount ?? $invoice->amount ?? 0) }}
                                        | مانده: {{ number_format($invoice->outstanding) }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div class="col-md-3">
                        <label for="bank_id" class="form-label">بانک</label>
                        <select id="bank_id" name="bank_id" class="form-control" required>
                            @foreach($banks as $bank)
                                <option value="{{ $bank->id }}" {{ $loop->first ? 'selected' : '' }}>
                                    {{ $bank->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="amount" class="form-label">مبلغ (تومان)</label>
                        <input type="number" step="0.01" name="amount" id="amount" class="form-control" required>
                    </div>

                    <div class="col-md-2">
                        <label for="received_at" class="form-label">تاریخ (شمسی)</label>
                        <input type="text" name="received_at" id="received_at" class="form-control"
                               value="{{ old('received_at', $today ?? Jalalian::now()->format('Y/m/d')) }}">
                    </div>
                </div>

                <button class="btn btn-success">ثبت دریافتی</button>
            </form>
        </div>
    </div>



    
  {{-- جدول لیست دریافتی‌ها --}}

{{-- فیلتر --}}
<form method="GET" action="{{ route('received-payments.index') }}" class="mb-3">
    <label>
        <input type="checkbox" name="only_debts" value="1"
               {{ request('only_debts') ? 'checked' : '' }}>
        نمایش فقط بدهکارها
    </label>
    <button type="submit" class="btn btn-sm btn-primary">اعمال فیلتر</button>
</form>


<div class="card">
    <div class="card-header">لیست دریافتی‌ها</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>فاکتور</th>
                        <th>مشتری</th>
                        <th>بانک</th>
                        <th>مبلغ</th>
                        <th>تاریخ دریافت</th>
                        <th>بدهی باقی‌مانده</th> {{-- ستون جدید --}}
                        <th style="width:150px;">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($receivedPayments as $payment)
                        @php
                            $remaining = optional($payment->invoice)?->remainingAmount() ?? 0;
                        @endphp
                        <tr>
                            <td>{{ $payment->id }}</td>
                            <td>فاکتور #{{ optional($payment->invoice)->id ?? '-' }}</td>
                            <td>{{ optional(optional($payment->invoice)->customer)->name ?? '-' }}</td>
                            <td>{{ optional($payment->bank)->name ?? '-' }}</td>
                            <td>{{ number_format($payment->amount) }}</td>
                            <td>
                                @php
                                    $dt = $payment->received_at ?? $payment->payment_date ?? $payment->created_at;
                                @endphp
                                {{ $dt ? Jalalian::fromDateTime($dt)->format('Y/m/d') : '-' }}
                            </td>
                            <td>
                                @if($remaining > 0)
                                    <span class="text-danger fw-bold">
                                        {{ number_format($remaining) }}
                                    </span>
                                @else
                                    <span class="text-success fw-bold">تسویه</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('received-payments.edit', $payment->id) }}" class="text-blue-600">✏️</a>
                                <form action="{{ route('received-payments.destroy', $payment->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('آیا مطمئن هستید؟')" class="text-red-600">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center">هیچ دریافتی ثبت نشده است.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>


                {{-- صفحه‌بندی (اگر paginate هست) --}}
                @if(method_exists($receivedPayments, 'links'))
                    <div class="mt-3">{{ $receivedPayments->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    // پر شدن خودکار مبلغ مانده
    document.addEventListener('DOMContentLoaded', function() {
        const invoiceSelect = document.getElementById('invoice_id');
        const amountInput = document.getElementById('amount');

        if (invoiceSelect) {
            invoiceSelect.addEventListener('change', function () {
                const opt = this.options[this.selectedIndex];
                const remaining = opt ? opt.getAttribute('data-amount') : '';
                if (remaining !== null && remaining !== '') {
                    amountInput.value = remaining;
                } else {
                    amountInput.value = '';
                }
            });
        }
    });
</script>
@endsection
