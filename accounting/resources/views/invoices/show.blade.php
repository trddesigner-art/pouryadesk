<h2>فاکتور شماره {{ $invoice->id }}</h2>

<p><strong>مشتری:</strong> {{ $invoice->customer->name }}</p>
<p><strong>تاریخ:</strong> {{ $invoice->invoice_date }}</p>
<p><strong>مبلغ کل:</strong> {{ number_format($invoice->total_amount) }} تومان</p>

<h4>خدمات:</h4>

<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>عنوان خدمت</th>
            <th>تعداد</th>
            <th>قیمت واحد</th>
            <th>جمع</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoice->services as $service)
            <tr>
                <td>{{ $service->title }}</td>
                <td>{{ $service->pivot->quantity }}</td>
                <td>{{ number_format($service->pivot->price) }}</td>
                <td>{{ number_format($service->pivot->quantity * $service->pivot->price) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<br>
<a href="{{ route('invoices.index') }}">🔙 بازگشت به لیست</a>
