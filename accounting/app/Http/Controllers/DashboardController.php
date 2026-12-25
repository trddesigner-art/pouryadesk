<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReceivedPayment;
use App\Models\Expense;
use Carbon\Carbon;
use Morilog\Jalali\Jalalian;

class DashboardController extends Controller
{
    public function index()
    {
        $monthlyIncome = [];
        $monthlyExpenses = [];
        $monthlyProfit = [];

        // مقداردهی اولیه برای ۱۲ ماه (فروردین تا اسفند)
        for ($i = 1; $i <= 12; $i++) {
            $monthlyIncome[$i] = 0;
            $monthlyExpenses[$i] = 0;
            $monthlyProfit[$i] = 0;
        }

        // دریافت مبالغ پرداخت‌شده (درآمد واقعی)
        $received = ReceivedPayment::all();

        foreach ($received as $item) {
            if (!$item->received_at) continue; // بررسی خالی نبودن تاریخ
            $date = Jalalian::fromDateTime($item->received_at);
            $month = $date->getMonth();
            $year = $date->getYear();

            if ($year == Jalalian::now()->getYear()) {
                $monthlyIncome[$month] += $item->amount;
            }
        }

        // دریافت هزینه‌ها
        $expenses = Expense::all();

        foreach ($expenses as $expense) {
            if (!$expense->expense_date) continue; // بررسی خالی نبودن تاریخ

            $date = Jalalian::fromDateTime($expense->expense_date);
            $month = $date->getMonth();
            $year = $date->getYear();

            if ($year == Jalalian::now()->getYear()) {
                $monthlyExpenses[$month] += $expense->amount;
            }
        }

        // محاسبه سود هر ماه
        for ($i = 1; $i <= 12; $i++) {
            $monthlyProfit[$i] = $monthlyIncome[$i] - $monthlyExpenses[$i];
        }

        return view('dashboard.index', [
            'monthlyIncome' => array_values($monthlyIncome),
            'monthlyExpenses' => array_values($monthlyExpenses),
            'monthlyProfit' => array_values($monthlyProfit),
        ]);
    }
}
