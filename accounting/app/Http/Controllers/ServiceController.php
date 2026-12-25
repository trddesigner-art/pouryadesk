<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

 public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'price' => 'required|numeric',
    ]);

    Service::create($validated);

    return redirect()->route('services.index')->with('success', 'خدمت با موفقیت افزوده شد.');
}


    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

public function update(Request $request, Service $service)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'price' => 'required|numeric',
    ]);

    $service->update($validated);

    return redirect()->route('services.index')->with('success', 'خدمت با موفقیت ویرایش شد.');
}


    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'خدمت با موفقیت حذف شد.');
    }
}

