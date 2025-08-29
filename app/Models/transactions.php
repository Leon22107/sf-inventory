<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class transactions extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['partner_id', 'type', 'credit', 'debt', 'payment_status', 'date'];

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
        $prefix = strtoupper(substr($type, 0, 1));
        do {
            $id = $prefix . rand(10000, 99999);
        } while (self::where('id', $id)->exists());

        return $id;
    }

    public function partner()
    {
        return $this->belongsTo(partners::class, 'partner_id', 'id');
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'transactions_items', 'transaction_id', 'item_id')
                ->withPivot('qty', 'price')
                ->withTimestamps();
    }


    public function payments()
    {
        return $this->hasMany(payments::class);
    }
}
