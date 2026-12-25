<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Bank;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class InvoiceController extends Controller
{
    // 📋 نمایش لیست فاکتورها و فرم ثبت
    public function index()
    {
        $invoices = Invoice::with(['customer', 'services', 'banks'])->latest()->get();
        $customers = Customer::all();
        $services = Service::all();
        $banks = Bank::all();

        return view('invoices.index', compact('invoices', 'customers', 'services', 'banks'));
    }

    // 📝 ثبت فاکتور جدید
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'description' => 'nullable|string',
            'invoice_date' => 'required|string', // شمسی
            'services' => 'required|array',
            'quantities' => 'required|array'
        ]);

// ==== تبدیل ایمن تاریخ شمسی به میلادی ====

// گرفتن تاریخ از فرم
$dateString = trim($request->invoice_date);

// تبدیل اعداد فارسی به انگلیسی
$dateString = str_replace(
    ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'],
    ['0','1','2','3','4','5','6','7','8','9'],
    $dateString
);

try {
    // تبدیل از شمسی به میلادی (فقط با یک فرمت مشخص و دقیق)
    $miladiDate = Jalalian::fromFormat('Y/m/d', $dateString)->toCarbon();
} catch (\Exception $e) {
    // اگر فرمت اشتباه بود یا خطایی رخ داد، تاریخ امروز قرار بده
    $miladiDate = now();
}


        // ==== ایجاد فاکتور اصلی ====
        $invoice = Invoice::create([
            'customer_id' => $validated['customer_id'],
            'description' => $validated['description'] ?? null,
            'invoice_date' => $miladiDate,
            'total_amount' => 0, // بعداً به‌روز می‌شود
        ]);

        // ==== افزودن خدمات به فاکتور و محاسبه جمع کل ====
        $total = 0;
        foreach ($request->services as $index => $serviceId) {
            $service = Service::findOrFail($serviceId);
            $quantity = isset($request->quantities[$index]) ? (int)$request->quantities[$index] : 1;
            $price = $service->price ?? 0;
            $subtotal = $price * $quantity;

            $invoice->services()->attach($serviceId, [
                'quantity' => $quantity,
                'price' => $price,
            ]);

            $total += $subtotal;
        }

        // به‌روزرسانی جمع کل
        $invoice->update(['total_amount' => $total]);

        // ==== ثبت دریافتی اولیه در بانک (اختیاری) ====
        if ($request->filled('bank_id')) {
            $bankId = $request->bank_id;
            // اگر خواستیم مبلغ دریافتی را هم ذخیره کنیم می‌توانیم از یک فیلد فرم استفاده کنیم؛
            // فعلاً همان جمع کل را به عنوان مبلغ دریافتی فرض می‌کنیم
            $invoice->banks()->attach($bankId, [
                'amount_received' => $total,
            ]);
        }

        return redirect()->route('invoices.index')->with('success', 'فاکتور با موفقیت ثبت شد.');
    }

    // ✏️ فرم ویرایش فاکتور
    public function edit(Invoice $invoice)
    {
        $customers = Customer::all();
        $services = Service::all();
        $banks = Bank::all();

        $invoice->load(['services', 'banks']);

        return view('invoices.edit', compact('invoice', 'customers', 'services', 'banks'));
    }

    // 🔄 بروزرسانی فاکتور
    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'invoice_date' => 'required|string', // شمسی
            'services' => 'required|array',
            'services.*' => 'exists:services,id',
            'quantities' => 'required|array',
            'quantities.*' => 'integer|min:1',
            'prices' => 'required|array',
            'prices.*' => 'numeric|min:0',
            'bank_id' => 'nullable|exists:banks,id',
        ]);
// ==== تبدیل ایمن تاریخ شمسی به میلادی ====

// گرفتن تاریخ از فرم
$dateString = trim($request->invoice_date);

// تبدیل اعداد فارسی به انگلیسی
$dateString = str_replace(
    ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'],
    ['0','1','2','3','4','5','6','7','8','9'],
    $dateString
);

try {
    // تبدیل از شمسی به میلادی (فقط با یک فرمت مشخص و دقیق)
    $miladiDate = Jalalian::fromFormat('Y/m/d', $dateString)->toCarbon();
} catch (\Exception $e) {
    // اگر فرمت اشتباه بود یا خطایی رخ داد، تاریخ امروز قرار بده
    $miladiDate = now();
}


        // به‌روزرسانی اطلاعات اصلی فاکتور
        $invoice->update([
            'customer_id' => $request->customer_id,
            'description' => $request->description ?? null,
            'bank_id' => $request->bank_id ?? null,
            'invoice_date' => $miladiDate,
        ]);

        // همگام‌سازی خدمات با تعداد و قیمت و محاسبه جمع کل
        $syncData = [];
        $total = 0;
        foreach ($request->services as $index => $serviceId) {
            $quantity = (int) ($request->quantities[$index] ?? 1);
            $price = (float) ($request->prices[$index] ?? 0);
            $subtotal = $price * $quantity;

            $syncData[$serviceId] = [
                'quantity' => $quantity,
                'price' => $price,
            ];

            $total += $subtotal;
        }

        $invoice->services()->sync($syncData);
        $invoice->update(['total_amount' => $total]);

        return redirect()->route('invoices.index')->with('success', 'فاکتور با موفقیت ویرایش شد.');
    }

    // 🗑️ حذف فاکتور
    public function destroy(Invoice $invoice)
    {
        $invoice->services()->detach();
        $invoice->banks()->detach();
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'فاکتور حذف شد.');
    }
}
