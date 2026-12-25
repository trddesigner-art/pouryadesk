<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ReceivedPayment;

class Invoice extends Model



{
    protected $fillable = ['customer_id', 'service_id', 'invoice_date', 'total_amount', 'description', 'total', 'bank_id'];


// App\Models\Invoice.php
public function customer()
{
    return $this->belongsTo(Customer::class);
}



public function services()
{
    return $this->belongsToMany(Service::class)->withPivot('quantity', 'price');
}

public function banks()
{
    return $this->belongsToMany(Bank::class)
        ->withPivot('amount_received')
        ->withTimestamps();
}


    public function receivedPayments()
    {
        return $this->hasMany(ReceivedPayment::class);
    }

    // بازگرداندن مجموع کل فاکتور (پشتیبانی از اسم ستون‌های مختلف)
    public function totalAmount(): float
    {
        return (float) ($this->total ?? $this->total_amount ?? $this->grand_total ?? $this->amount ?? 0);
    }

    // مجموع دریافتی‌های مرتبط با این فاکتور
    public function receivedAmount(): float
    {
        // اگر رابطه از قبل eager-loaded است بهتر است از کالکولیشن استفاده شود:
        if ($this->relationLoaded('receivedPayments')) {
            return (float) $this->receivedPayments->sum('amount');
        }
        // در غیر این صورت از کوئری استفاده می‌کنیم
        return (float) $this->receivedPayments()->sum('amount');
    }

    // مانده (بدهی) فاکتور
    public function remainingAmount(): float
    {
        $remaining = $this->totalAmount() - $this->receivedAmount();
        return $remaining > 0 ? (float) $remaining : 0.0;
    }



}
