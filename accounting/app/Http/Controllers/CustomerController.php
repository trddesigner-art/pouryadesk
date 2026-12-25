<?php

namespace App\Http\Controllers;

use App\Models\Customer;

use Illuminate\Http\Request;


class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $query = \App\Models\Customer::query();

    // اگر چیزی در سرچ وارد شده باشد
    if ($request->has('search') && $request->search != '') {
        $query->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('phone', 'like', '%' . $request->search . '%');
    }

    $customers = $query->latest()->get();

    return view('customers.index', compact('customers'));
}



    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    return view('customers.create');
}


    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'phone' => 'nullable',
        'company' => 'nullable',
        'address' => 'nullable',
    ]);

    Customer::create($request->all());

    return redirect()->route('customers.index')->with('success', 'مشتری با موفقیت ثبت شد.');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {

    return view('customers.edit', compact('customer'));
    


    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, Customer $customer)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:500',
    ]);

    $customer->update($validated);

    return redirect()->route('customers.index')->with('success', 'مشتری با موفقیت به‌روزرسانی شد');
}


    /**
     * Remove the specified resource from storage.
     */
public function destroy(Customer $customer)
{
    $customer->delete();
    return redirect()->route('customers.index')->with('success', 'مشتری با موفقیت حذف شد');
}
// برای سرچ نام متشتری در فاکتور ها

public function search(Request $request)
{
    $term = $request->get('term', '');

    $customers = \App\Models\Customer::where('name', 'like', "%$term%")
        ->orWhere('phone', 'like', "%$term%")
        ->limit(10)
        ->get(['id', 'name', 'phone']);

    $results = $customers->map(function ($customer) {
        return [
            'id' => $customer->id,
            'text' => $customer->name . ' (' . $customer->phone . ')'
        ];
    });

    return response()->json($results);
}

}
