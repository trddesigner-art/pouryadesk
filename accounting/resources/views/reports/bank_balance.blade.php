@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>💰 گزارش موجودی بانک‌ها</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>نام بانک</th>
                    <th>شماره حساب</th>
                    <th>موجودی</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($banksWithBalance as $bank)
                    <tr>
                        <td>{{ $bank['name'] }}</td>
                        <td>{{ $bank['account_number'] }}</td>
                        <td>{{ number_format($bank['balance']) }} تومان</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
