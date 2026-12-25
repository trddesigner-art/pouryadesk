<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;
use App\Models\Invoice;
use App\Models\Service;
use App\Models\Expense;
use Carbon\Carbon;

class ChartController extends Controller
{
    /**
     * 📊 درآمد ماهانه (جمع دریافتی‌ها از جدول received_payments)
     */
    public function getMonthlyIncomeData()
    {
        $payments = DB::table('received_payments')
            ->select('amount', 'received_at')
            ->get();

        $monthlyData = [];

        foreach ($payments as $payment) {
            $jDate = Jalalian::fromDateTime($payment->received_at);
            $key = $jDate->format('Y/m'); // مثال: 1404/05

            if (!isset($monthlyData[$key])) {
                $monthlyData[$key] = 0;
            }

            $monthlyData[$key] += $payment->amount;
        }

        ksort($monthlyData);

        return response()->json($monthlyData);
    }

    /**
     * 📊 هزینه ماهانه (جمع هزینه‌ها از جدول expenses)
     */
    public function getMonthlyExpenseData()
    {
        $expenses = Expense::select('amount', 'expense_date')->get();

        $monthlyData = [];

        foreach ($expenses as $expense) {
            $jDate = Jalalian::fromDateTime($expense->expense_date);
            $key = $jDate->format('Y/m'); // مثال: 1404/05

            if (!isset($monthlyData[$key])) {
                $monthlyData[$key] = 0;
            }

            $monthlyData[$key] += $expense->amount;
        }

        ksort($monthlyData);

        return response()->json($monthlyData);
    }

    /**
     * 📊 نمودار سود ماهانه = درآمد - هزینه
     */
public function monthlyProfit()
{
    $income = DB::table('received_payments')
        ->selectRaw("DATE_FORMAT(received_at, '%Y-%m') as ym, SUM(amount) as total_income")
        ->groupBy('ym')
        ->pluck('total_income', 'ym');

    $expenses = DB::table('expenses')
        ->selectRaw("DATE_FORMAT(expense_date, '%Y-%m') as ym, SUM(amount) as total_expense")
        ->groupBy('ym')
        ->pluck('total_expense', 'ym');

    $months = collect($income->keys())
        ->merge($expenses->keys())
        ->unique()
        ->sort()
        ->values();

    $result = [];
    foreach ($months as $ym) {
        $net = ($income[$ym] ?? 0) - ($expenses[$ym] ?? 0);

        // ساخت تاریخ میلادی ابتدای ماه و تبدیل به جلالی
        $carbon = Carbon::createFromFormat('Y-m', $ym)->startOfMonth();
        $label = Jalalian::fromCarbon($carbon)->format('%B %Y'); // مثل: مرداد 1404

        $result[$label] = (float) $net;
    }

    // مرتب‌سازی طبیعی بر اساس برچسب فارسی ماه‌ها (اختیاری)
    ksort($result, SORT_NATURAL);

    return response()->json($result);
}

    /**
     * 📊 نمودار تعداد سفارش خدمات به تفکیک ماه (از جدول میانی invoice_service)
     */
public function serviceOrders()
{
    $invoices = Invoice::select(
        DB::raw("MONTH(created_at) as month"),
        DB::raw("YEAR(created_at) as year"),
        'service_id',
        DB::raw("COUNT(*) as total")
    )->groupBy('year', 'month', 'service_id')->get();

    $grouped = [];

    foreach ($invoices as $invoice) {
        $jDate = Jalalian::fromDateTime("{$invoice->year}-{$invoice->month}-01");
        $monthKey = $jDate->format('%B %Y'); // مثال: تیر 1403
        $serviceName = Service::find($invoice->service_id)?->name ?? 'نامشخص';

        $grouped[$monthKey][$serviceName] = $invoice->total;
    }

    return response()->json($grouped);
}


public function serviceOrdersPerMonth()
{
    $data = DB::table('invoice_service')
        ->join('services', 'invoice_service.service_id', '=', 'services.id')
        ->join('invoices', 'invoice_service.invoice_id', '=', 'invoices.id')
        ->select(
            DB::raw('DATE_FORMAT(invoices.created_at, "%Y-%m") as month'),
            'services.title as service_name', // اینجا تغییر دادم
            DB::raw('SUM(invoice_service.quantity) as total_quantity')
        )
        ->groupBy('month', 'service_name')
        ->orderBy('month')
        ->get();

    return response()->json($data);
}
}
