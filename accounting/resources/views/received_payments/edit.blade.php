@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">ویرایش دریافتی</h2>

    <form action="{{ route('received-payments.update', $receivedPayment->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- انتخاب فاکتور --}}
        <div class="mb-3">
            <label for="invoice_id" class="form-label">انتخاب فاکتور</label>
            <select name="invoice_id" id="invoice_id" class="form-control" required>
                @foreach($invoices as $invoice)
                    <option value="{{ $invoice->id }}" 
                        {{ $receivedPayment->invoice_id == $invoice->id ? 'selected' : '' }}>
                        فاکتور شماره {{ $invoice->id }} - مبلغ کل: {{ number_format($invoice->total_amount) }} - بدهی: {{ number_format($invoice->remainingAmount()) }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- انتخاب بانک --}}
        <div class="mb-3">
            <label for="bank_id" class="form-label">انتخاب بانک</label>
            <select name="bank_id" id="bank_id" class="form-control" required>
                @foreach($banks as $bank)
                    <option value="{{ $bank->id }}" {{ $receivedPayment->bank_id == $bank->id ? 'selected' : '' }}>
                        {{ $bank->name }} (موجودی: {{ number_format($bank->balance) }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- مبلغ --}}
        <div class="mb-3">
            <label for="amount" class="form-label">مبلغ دریافتی</label>
            <input type="number" name="amount" id="amount" class="form-control" 
                   value="{{ $receivedPayment->amount }}" required>
        </div>

        {{-- تاریخ --}}
        <div class="mb-3">
            <label for="received_at" class="form-label">تاریخ دریافتی</label>
            <input type="date" name="received_at" id="received_at" class="form-control" 
                   value="{{ $receivedPayment->received_at }}" required>
        </div>

        <button type="submit" class="btn btn-success">ذخیره تغییرات</button>
        <a href="{{ route('received-payments.index') }}" class="btn btn-secondary">بازگشت</a>
    </form>
</div>
@endsection
