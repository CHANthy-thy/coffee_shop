<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'table_id',
        'total_price',
        'status',
        'payment_type',
        'created_at',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function table()
    {
        return $this->belongsTo(CoffeeTable::class, 'table_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
