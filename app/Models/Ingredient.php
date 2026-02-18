<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'name',
        'stock_qty',
    ];

    protected $casts = [
        'stock_qty' => 'decimal:2',
    ];

    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'recipes')
            ->withPivot('amount');
    }
}
