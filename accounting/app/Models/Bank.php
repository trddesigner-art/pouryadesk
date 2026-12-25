<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Bank;


class Bank extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'balance'];



public function invoices()
{
    return $this->hasMany(Invoice::class);
}


public function receivedPayments()
{
    return $this->hasMany(\App\Models\ReceivedPayment::class);
}

}
