<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoffeeTable extends Model
{
    use HasFactory;

    protected $table = 'tables';

    public $timestamps = false;

    protected $fillable = [
        'qr_code',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'table_id');
    }
}
