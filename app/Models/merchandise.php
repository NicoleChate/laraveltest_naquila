<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class merchandise extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'name',
        'stock_quantity',
        'price',
        'category_id',
    ];

    public function category(): BelongsTo {
        return $this->belongsTo(category::class);
    }

    public function orders(): HasMany {
        return $this->hasMany(order::class);
    }   
}
