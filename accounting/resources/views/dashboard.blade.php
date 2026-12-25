@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">داشبورد</h2>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">خوش آمدید</h5>
                        <p class="card-text">کاربر: {{ auth()->user()->email ?? '---' }}</p>

                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                          <button type="submit" class="btn btn-danger btn-sm">خروج</button>
                        </form>
                        
                    </div>
                </div>
            </div>

            <!-- اگر خواستی، این‌ها نمونه کارت‌های تستی‌اند -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">میانبرها</h6>
                        <a class="btn btn-primary btn-sm" href="{{ route('invoices.index') }}">فاکتورها</a>
                        <a class="btn btn-outline-secondary btn-sm" href="{{ route('customers.index') }}">مشتری‌ها</a>
                        <a class="btn btn-outline-secondary btn-sm" href="{{ route('services.index') }}">خدمات</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
