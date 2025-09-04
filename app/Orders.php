<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id', 'ordered_at'];

    public function customers()
    {
        return $this->belongsTo(Customers::class);
    }

    public function payments()
    {
        return $this->hasMany(Payments::class);
    }

    public function menuItems()
    {
        return $this->belongsToMany(Menu_Items::class)
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}
