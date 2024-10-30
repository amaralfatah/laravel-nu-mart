<?php

namespace App\Models\User;

use App\Models\Admingudang\ProdukModel;
use App\Models\Admingudang\SubVariasiModel;
use App\Models\Admingudang\VariasiModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasUuids;

    protected $fillable = [
        'cart_id',
        'product_id',
        'variant_id',
        'sub_variant_id',
        'qty',
        'price',
        'subtotal',
        'selected',
        'status',
    ];

    protected $casts = [
        'qty' => 'integer',
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'selected' => 'boolean',
    ];

    /**
     * Get the cart that owns the item
     */
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Get the product associated with the cart item
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(ProdukModel::class, 'product_id');
    }

    /**
     * Get the variant associated with the cart item
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(VariasiModel::class, 'variant_id');
    }

    /**
     * Get the sub variant associated with the cart item
     */
    public function subVariant(): BelongsTo
    {
        return $this->belongsTo(SubVariasiModel::class, 'sub_variant_id');
    }

    /**
     * Calculate subtotal before saving
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($cartItem) {
            $cartItem->subtotal = $cartItem->qty * $cartItem->price;
        });
    }
}
