<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_number',
        'payment_id',
        'user_id',
        'store_id',
        'total_amount',
    ];
    public function store()
    {
        return $this->belongsTo(User::class, 'store_id');
    }
    public function cashier()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}
