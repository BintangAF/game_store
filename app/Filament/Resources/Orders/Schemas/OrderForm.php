<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('User')
                    ->relationship('user', 'username')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('status')
                    ->options(Order::STATUSES)
                    ->default('pending')
                    ->required()
                    ->helperText('Hanya order berstatus "Paid" yang membuat game muncul di koleksi user.'),
                TextInput::make('payment_method')
                    ->maxLength(25),
                TextInput::make('total_amount')
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(0)
                    ->default(0)
                    ->required()
                    ->helperText('Dihitung ulang otomatis saat game ditambah atau dihapus dari order.'),
            ]);
    }
}
