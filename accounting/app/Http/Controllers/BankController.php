<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use Illuminate\Http\Request;

class BankController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    
public function index()
{
    $banks = Bank::all();
    return view('banks.index', compact('banks'));
}

public function create()
{
    return view('banks.create');
}

public function store(Request $request)
{
    Bank::create($request->validate([
        'name' => 'required',
        'account_number' => 'nullable',
    ]));

    return redirect()->route('banks.index')->with('success', 'بانک با موفقیت ثبت شد.');
}


    /**
     * Display the specified resource.
     */
    public function show(Bank $bank)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bank $bank)
{
    return view('banks.edit', compact('bank'));
}

public function update(Request $request, Bank $bank)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'account_number' => 'nullable|string|max:255',
        'description' => 'nullable|string',
    ]);

    $bank->update($validated);

    return redirect()->route('banks.index')->with('success', 'بانک با موفقیت ویرایش شد.');
}

public function destroy(Bank $bank)
{
    $bank->delete();
    return redirect()->route('banks.index')->with('success', 'بانک با موفقیت حذف شد.');
}



public function balance()
{
    
    $banks = Bank::with('invoices')->get();

    $banksWithBalance = $banks->map(function ($bank) {
        $total = $bank->invoices->flatMap->services->sum(function ($service) {
            return $service->pivot->quantity * $service->pivot->price;
        });
        
        return [
            'name' => $bank->name,
            'account_number' => $bank->account_number,
            'balance' => $total,
        ];
    });

    return view('banks.balance', compact('banksWithBalance'));
}






}
