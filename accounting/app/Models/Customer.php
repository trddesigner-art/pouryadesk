<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;




class Customer extends Model
{
    public function customer()
{
    return $this->belongsTo(Customer::class);
}

public function service()
{
    return $this->belongsTo(Service::class);
}

protected $fillable = ['name', 'phone', 'company', 'address'];


}
