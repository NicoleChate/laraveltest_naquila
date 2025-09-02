<?php

namespace App\Models;

use Illluminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'merchandise_id',
        'quantity',
        'total_price',
    ];
    public function merchandise(): BelongsTo {
        return $this->belongsTo(Merchandise::class);
    }
}
