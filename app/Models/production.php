<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class production extends Model
{
    use HasFactory;
    public function product()
    {
        return $this->belongsTo(Item::class, 'product_id');
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'production_items', 'production_id', 'item_id')
                    ->withPivot('qty', 'unit')
                    ->withTimestamps();
    }
}
