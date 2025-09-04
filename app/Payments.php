<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payments extends Model
{
    use HasFactory;

    protected $fillable = ['order_id', 'amount', 'payment_method', 'paid_at'];

    public function orders()
    {
        return $this->belongsTo(Orders::class);
    }
}
