<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_number',
        'name',
        'description',
        'category',
        'brand',
        'quantity',
        'reorder_point',
        'cost_price',
        'sell_price',
        'location',
        'supplier',
        'supplier_part_number'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'reorder_point' => 'integer',
        'cost_price' => 'decimal:2',
        'sell_price' => 'decimal:2'
    ];

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function checkStockLevel()
    {
        return \App\Library\InventoryManager::checkStockLevel(
            $this->id,
            $this->quantity,
            $this->reorder_point
        );
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('quantity <= reorder_point');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('quantity', 0);
    }
}
