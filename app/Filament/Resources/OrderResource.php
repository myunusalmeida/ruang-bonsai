<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers\DetailsRelationManager;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Pesanan';
    protected static ?string $pluralModelLabel = 'Pesanan';
    protected static ?string $slug = 'pesanan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pesanan')
                    ->schema([
                        Forms\Components\TextInput::make('id')
                            ->label('ID Pesanan')
                            ->disabled(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'in_cart' => 'Dalam Keranjang',
                                'pending' => 'Menunggu',
                                'in_shipping' => 'Dalam Pengiriman',
                                'delivered' => 'Terkirim',
                                'success' => 'Sukses',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Informasi Pengiriman')
                    ->schema([
                        Forms\Components\Select::make('shipping_status')
                            ->options([
                                'preparing' => 'Disiapkan',
                                'shipped' => 'Dikirim',
                                'in_transit' => 'Dalam Perjalanan',
                                'delivered' => 'Terkirim',
                            ])
                            ->label('Status Pengiriman'),
                        Forms\Components\TextInput::make('tracking_number')
                            ->label('Nomor Resi'),
                        Forms\Components\DateTimePicker::make('estimated_arrival')
                            ->label('Perkiraan Tiba'),
                        Forms\Components\TextInput::make('courier')
                            ->label('Kurir'),
                        Forms\Components\TextInput::make('courier_service')
                            ->label('Layanan Kurir'),
                    ])->columns(2),

                Forms\Components\Section::make('Status Pembayaran')
                    ->schema([
                        Forms\Components\Select::make('payment_status')
                            ->options([
                                'unpaid' => 'Belum Dibayar',
                                'paid' => 'Lunas',
                                'refunded' => 'Dikembalikan',
                            ])
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()
                    ->latest()
                    ->where('status', '!=', 'in_cart')
            )
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID Pesanan')
                    ->formatStateUsing(fn($state) => 'ORD-' . str_pad($state, 6, '0', STR_PAD_LEFT))
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pelanggan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('grand_total')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\SelectColumn::make('status')
                    ->options([
                        'in_cart' => 'Dalam Keranjang',
                        'pending' => 'Menunggu',
                        'in_shipping' => 'Dalam Pengiriman',
                        'delivered' => 'Terkirim',
                        'success' => 'Sukses',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->label('Status'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Pesanan')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        // 'in_cart' => 'Dalam Keranjang',
                        'pending' => 'Menunggu',
                        'in_shipping' => 'Dalam Pengiriman',
                        'delivered' => 'Terkirim',
                        'success' => 'Sukses',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->label('Status'),
                Tables\Filters\SelectFilter::make('payment_status')
                    ->options([
                        'unpaid' => 'Belum Dibayar',
                        'paid' => 'Lunas',
                        'refunded' => 'Dikembalikan',
                    ])
                    ->label('Status Pembayaran'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('Lihat'),
                Tables\Actions\EditAction::make()->label('Edit'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('Hapus yang Dipilih'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            DetailsRelationManager::class,
            // PaymentRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
