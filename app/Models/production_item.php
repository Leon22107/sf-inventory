<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class production_item extends Model
{
    use HasFactory;
    public function production() {
        return $this->belongsTo(Production::class);
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'production_items', 'production_id', 'item_id')
                    ->withPivot('qty', 'unit')
                    ->withTimestamps();
    }
}
