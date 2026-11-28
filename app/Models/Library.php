<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'game_id', 'order_id'])]
#[Guarded(['id'])]
class Library extends Model
{
    use HasFactory;

    // relasi Many to One
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
