<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['title', 'description', 'price'];

// App\Models\Service.php
public function invoices()
{
    return $this->belongsToMany(Invoice::class)->withPivot('quantity', 'price');
}

}
