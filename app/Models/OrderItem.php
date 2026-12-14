<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('order_items')]
#[Fillable(['order_id', 'game_id', 'price_at_purchase'])]
#[Guarded(['id'])]
class OrderItem extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        $recalculate = function (OrderItem $item) {
            $order = $item->order;

            $order?->update(['total_amount' => $order->items()->sum('price_at_purchase')]);
        };

        static::saved($recalculate);
        static::deleted($recalculate);
    }

    protected function casts()
    {
        return ['price_at_purchase' => 'decimal:2'];
    }

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id') ;
    }
}
