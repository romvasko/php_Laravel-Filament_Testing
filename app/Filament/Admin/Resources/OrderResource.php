<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\OrderResource\Pages;
use App\Filament\Admin\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use App\Models\Product;
use Filament\Actions\DeleteAction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Validation\Rules\Numeric;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->required(),
                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'name')
                    ->required()
                    ->live(debounce: '1s')
                    ->afterStateUpdated(function(Get $get, Set $set, ?string $state) 
                    {   
                        $productPrice = Product::where('id', $get('product_id') )->value('cost');
                        // $productPrice = 1;
                        $set('order_cost', $get('order_quantity')*($productPrice) ); 
                    
                    }),
                Forms\Components\TextInput::make('order_quantity')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->default(1)
                    ->live(debounce: '1s')
                    ->disabled(fn(Get $get) : bool => ! $get('product_id'))
                    ->afterStateUpdated(function(Get $get, Set $set, ?string $state) 
                    {   
                        $productPrice = Product::where('id', $get('product_id') )->value('cost');
                        // $productPrice = 1;
                        $set('order_cost', $get('order_quantity')*($productPrice) ); 
                    
                    }),
                Forms\Components\TextInput::make('order_cost')
                    ->required()
                    ->numeric()
                    ->readOnly()
                    ,
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('phone')
                    ->grow(),
                Tables\Columns\TextColumn::make('product.name')
                    ->numeric()
                    ->sortable()
                    ->grow(),
                Tables\Columns\TextColumn::make('order_quantity')
                    ->numeric()
                    ->sortable()
                    ->grow(),
                Tables\Columns\TextColumn::make('order_cost')
                    ->numeric()
                    ->sortable()
                    ->grow(),
                Tables\Columns\TextColumn::make('status')
                    ->searchable()
                    ->grow(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('Approve')
                ->action(function (Order $order){
                    $order->status = 'Принято';
                    $order->save();
                    // $this->refreshFormData([
                    //     'status',
                    // ]);
                }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
    
}
