<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Morilog\Jalali\Jalalian;

class ExpenseController extends Controller
{
    // 📋 لیست هزینه‌ها
    public function index()
    {
        $expenses = Expense::latest()->get();
        return view('expenses.index', compact('expenses'));
    }

    // ➕ فرم ایجاد هزینه
    public function create()
    {
        return view('expenses.create');
    }

    // 💾 ذخیره هزینه جدید
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'description' => 'nullable|string',
            'expense_date' => 'required',
        ]);

        // 📆 تبدیل تاریخ شمسی به میلادی
        $expenseDate = Jalalian::fromFormat('Y/m/d', $validated['expense_date'])->toCarbon()->toDateString();

        Expense::create([
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'description' => $validated['description'],
            'expense_date' => $expenseDate,
        ]);

        return redirect()->route('expenses.index')->with('success', 'هزینه با موفقیت ثبت شد.');
    }

    // ✏️ ویرایش هزینه
    public function edit(Expense $expense)
    {
        return view('expenses.edit', compact('expense'));
    }

    // 🔁 بروزرسانی هزینه
    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'expense_date' => 'required',
            'description' => 'nullable|string',
        ]);

        // 📆 تبدیل تاریخ شمسی به میلادی (مثلاً 1404/08/01 → 2025-10-23)
        $miladiDate = Jalalian::fromFormat('Y/m/d', $validated['expense_date'])->toCarbon()->toDateString();

        $expense->update([
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'expense_date' => $miladiDate,
            'description' => $validated['description'],
        ]);

        return redirect()->route('expenses.index')->with('success', 'هزینه با موفقیت ویرایش شد.');
    }

    // ❌ حذف هزینه
    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'هزینه با موفقیت حذف شد.');
    }
}
