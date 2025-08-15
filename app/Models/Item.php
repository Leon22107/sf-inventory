<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;
    protected $table = 'items';
    protected $fillable = [
        'id', 'type', 'name', 'sku', 'unit',
        'start', 'current', 'minimal', 'price'
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($item) {
            if (empty($item->id)) {
                $item->id = self::generateCustomId($item->type);
            }
        });
    }

    public static function generateCustomId($type)
    {
        $prefix = strtoupper(substr($type, 0, 1)); // P or M
        do {
            $id = $prefix . rand(10000, 99999);
        } while (self::where('id', $id)->exists());

        return $id;
    }

    public function materials()
    {
        return $this->belongsToMany(Item::class, 'compositions', 'product_id', 'material_id')
                    ->withPivot('id','quantity', 'unit')
                    ->withTimestamps(); // hanya ambil material
    }

    public function usedInProducts()
    {
        return $this->belongsToMany(Item::class, 'compositions', 'material_id', 'product_id')
                    ->withPivot('id','quantity', 'unit')
                    ->withTimestamps(); // hanya ambil produk
    }
}
