<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class composition extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'product_id',
        'material_id',
        'quantity',
        'units'
    ];
    public function product()
    {
        return $this->belongsTo(Item::class, 'product_id');
    }

    public function material()
    {
        return $this->belongsTo(Item::class, 'material_id');
    }
}
