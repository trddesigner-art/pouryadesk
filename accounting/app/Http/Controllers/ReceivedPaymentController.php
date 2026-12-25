<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Bank;
use App\Models\ReceivedPayment;
use Carbon\Carbon;
use Morilog\Jalali\Jalalian;

class ReceivedPaymentController extends Controller
{
    // صفحه اصلی: فرم + جدول
public function index(Request $request)
{
    // 1) لیست فاکتورهایی که مانده دارند (برای select فاکتور)
    $invoices = Invoice::with('receivedPayments', 'customer')->get()->map(function ($inv) {
        $total = $inv->total ?? $inv->total_amount ?? $inv->grand_total ?? $inv->amount ?? 0;
        $received = (float) $inv->receivedPayments->sum('amount');
        $inv->outstanding = max(0, $total - $received);
        return $inv;
    })->filter(function($inv) {
        return $inv->outstanding > 0;
    })->values();

    // 2) لیست بانک‌ها برای select
    $banks = Bank::all();

    // 3) کوئری دریافتی‌ها (قابل فیلتر شدن)
    $query = ReceivedPayment::with(['invoice.customer', 'bank']);

    // اگر کاربر فیلتر "فقط بدهکارها" را فعال کرد، فقط دریافتی‌هایی که فاکتورشان هنوز مانده دارد بیار
if ($request->has('only_debts') && $request->only_debts == 1) {
    $query->whereHas('invoice', function($q) {
        $q->whereRaw("(invoices.total_amount 
            - (SELECT COALESCE(SUM(amount),0) 
               FROM received_payments 
               WHERE invoice_id = invoices.id)
        ) > 0");
    });
}

    $receivedPayments = $query->latest()->paginate(12); // یا ->get() اگر paginate نمی‌خوای

    $today = Jalalian::now()->format('Y/m/d');

    return view('received_payments.index', compact('invoices', 'banks', 'receivedPayments', 'today'));
}
public function edit($id)
{
    $receivedPayment = ReceivedPayment::findOrFail($id);
    $invoices = Invoice::whereRaw('total_amount > (select coalesce(sum(amount),0) from received_payments where invoice_id = invoices.id and id != ?)', [$id])->get();
    $banks = Bank::all();

    return view('received_payments.edit', compact('receivedPayment', 'invoices', 'banks'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'invoice_id' => 'required|exists:invoices,id',
        'bank_id' => 'required|exists:banks,id',
        'amount' => 'required|numeric|min:1',
        'received_at' => 'required|date',
    ]);

    $receivedPayment = ReceivedPayment::findOrFail($id);

    // ۱. موجودی بانک قبلی را اصلاح کن
    $oldBank = Bank::findOrFail($receivedPayment->bank_id);
    $oldBank->balance -= $receivedPayment->amount;
    $oldBank->save();

    // ۲. بروزرسانی اطلاعات دریافتی
    $receivedPayment->invoice_id = $request->invoice_id;
    $receivedPayment->bank_id = $request->bank_id;
    $receivedPayment->amount = $request->amount;
    $receivedPayment->received_at = $request->received_at;
    $receivedPayment->save();

    // ۳. موجودی بانک جدید را اصلاح کن
    $newBank = Bank::findOrFail($request->bank_id);
    $newBank->balance += $request->amount;
    $newBank->save();

    return redirect()->route('received-payments.index')->with('success', 'دریافتی با موفقیت ویرایش شد.');
}

    // حذف
    public function destroy(ReceivedPayment $receivedPayment)
    {
        $receivedPayment->delete();
        return redirect()->route('received-payments.index')->with('success', 'پرداخت حذف شد.');
    }


public function create()
{
    return redirect()->route('received-payments.index');
}

public function store(Request $request)
{
    $request->validate([
        'invoice_id'  => 'required|exists:invoices,id',
        'bank_id'     => 'required|exists:banks,id',
        'amount'      => 'required|numeric|min:1',
        // چون تاریخ شمسی می‌فرستی، rule «date» نذار؛ خودمون تبدیل می‌کنیم
        'received_at' => 'required',
    ]);

    // تبدیل تاریخ شمسی به Carbon (میلادی)
    try {
        $receivedAt = \Morilog\Jalali\Jalalian::fromFormat('Y/m/d', $request->input('received_at'))
            ->toCarbon(); // خروجی قابل ذخیره در فیلد date
    } catch (\Throwable $e) {
        return back()
            ->withErrors(['received_at' => 'فرمت تاریخ نامعتبر است. مثال: 1404/06/04'])
            ->withInput();
    }

    // ذخیره
    \App\Models\ReceivedPayment::create([
        'invoice_id'  => $request->invoice_id,
        'bank_id'     => $request->bank_id,
        'amount'      => $request->amount,
        'received_at' => $receivedAt, // حتماً این کلید را بده
    ]);

    return redirect()->route('received-payments.index')
        ->with('success', 'دریافتی با موفقیت ثبت شد.');
}



}

