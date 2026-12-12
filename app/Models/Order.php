<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table(key: 'order_id')]
#[Fillable(['user_id', 'total_amount', 'status', 'payment_method', 'payment_ref', 'snap_token', 'paid_at'])]
#[Guarded(['order_id'])]
class Order extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Pending',
        'paid' => 'Paid',
        'failed' => 'Failed',
        'refunded' => 'Refunded',
    ];

    public const STATUS_COLORS = [
        'pending' => 'warning',
        'paid' => 'success',
        'failed' => 'danger',
        'refunded' => 'gray',
    ];

    protected function casts()
    {
        return ['total_amount' => 'decimal:2', 'paid_at' => 'datetime'];
    }

    // relasi many to one
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // relasi one to many
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function libraries()
    {
        return $this->hasMany(Library::class, 'order_id');
    }
}
