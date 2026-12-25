<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
public function bankBalance()
{
    $banks = Bank::with('receivedPayments')->get();

    $banksWithBalance = $banks->map(function ($bank) {
        $total = $bank->receivedPayments->sum('amount'); // مجموع مبالغ دریافتی این بانک
        return [
            'name' => $bank->name,
            'account_number' => $bank->account_number,
            'balance' => $total,
        ];
    });

    return view('reports.bank_balance', compact('banksWithBalance'));
}


public function charts()
{
    // 📌 درآمد ماهانه از دریافتی‌ها (بر اساس received_at)
    $monthlyIncome = DB::table('received_payments')
        ->selectRaw('YEAR(received_at) as year, MONTH(received_at) as month, SUM(amount) as total')
        ->groupByRaw('YEAR(received_at), MONTH(received_at)')
        ->orderByRaw('YEAR(received_at), MONTH(received_at)')
        ->get()
        ->keyBy(function ($item) {
            return $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT);
        });

    // 📌 هزینه ماهانه (بر اساس expense_date)
    $monthlyExpense = DB::table('expenses')
        ->selectRaw('YEAR(expense_date) as year, MONTH(expense_date) as month, SUM(amount) as total')
        ->groupByRaw('YEAR(expense_date), MONTH(expense_date)')
        ->orderByRaw('YEAR(expense_date), MONTH(expense_date)')
        ->get()
        ->keyBy(function ($item) {
            return $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT);
        });

    // 📌 محاسبه سود ماهانه (درآمد واقعی - هزینه)
    $allKeys = $monthlyIncome->keys()->merge($monthlyExpense->keys())->unique()->sort();

    $monthlyProfit = collect();
    foreach ($allKeys as $key) {
        $income = $monthlyIncome[$key]->total ?? 0;
        $expense = $monthlyExpense[$key]->total ?? 0;
        $monthlyProfit[$key] = $income - $expense;
    }

    return view('reports.charts', compact('monthlyIncome', 'monthlyExpense', 'monthlyProfit'));
}



}
