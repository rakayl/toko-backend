<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'store_id',
        'total_amount',
        'paid_amount',
        'change_amount',
        'method',
        'reference',
    ];

    public function sale()
    {
        return $this->hasOne(Sale::class);
    }
}
