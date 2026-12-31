<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // ========================================
                // IDENTIFICACAO DO PEDIDO
                // ========================================

                Section::make('Identificação do pedido')
                    ->description(
                        'Informações do cliente e identificação da solicitação.'
                    )
                    ->icon('heroicon-o-shopping-bag')
                    ->schema([

                        Select::make('customer_id')
                            ->label('Cliente')
                            ->relationship('customer', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabledOn('edit')
                            ->columnSpan(1),

                        TextInput::make('order_number')
                            ->label('Número do pedido')
                            ->default(fn () => 'ATC-' . Str::ulid())
                            ->readOnly()
                            ->unique(ignoreRecord: true)
                            ->required()
                            ->maxLength(40)
                            ->columnSpan(1),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ========================================
                // ANDAMENTO DO PEDIDO
                // ========================================

                Section::make('Andamento do pedido')
                    ->description(
                        'Controle da situação e dos prazos de produção.'
                    )
                    ->icon('heroicon-o-clipboard-document-list')
                    ->schema([

                        Select::make('status')
                            ->label('Situação')
                            ->options(Order::STATUSES)
                            ->default('pending')
                            ->required()
                            ->native(false),

                        DatePicker::make('desired_date')
                            ->label('Data desejada pelo cliente')
                            ->displayFormat('d/m/Y')
                            ->native(false),

                        DatePicker::make('estimated_delivery_date')
                            ->label('Previsão de conclusão')
                            ->displayFormat('d/m/Y')
                            ->native(false),

                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                // ========================================
                // ENTREGA
                // ========================================

                Section::make('Entrega e retirada')
                    ->description(
                        'Defina como o cliente receberá o pedido.'
                    )
                    ->icon('heroicon-o-truck')
                    ->schema([

                        Select::make('delivery_method')
                            ->label('Forma de recebimento')
                            ->options([
                                'pickup' => 'Retirada no Ateliê',
                                'delivery' => 'Entrega no endereço',
                            ])
                            ->default('pickup')
                            ->required()
                            ->native(false)
                            ->live()
                            ->afterStateUpdated(
                                function ($state, $set) {
                                    if ($state === 'pickup') {
                                        $set('delivery_fee', 0);
                                    }
                                }
                            ),

                        TextInput::make('delivery_fee')
                            ->label('Taxa de entrega')
                            ->prefix('R$')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(99999999.99)
                            ->step(0.01)
                            ->visible(
                                fn (Get $get): bool =>
                                    $get('delivery_method') === 'delivery'
                            )
                            ->helperText(
                                'Informe o valor combinado com o cliente.'
                            ),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // ========================================
                // ORCAMENTO
                // ========================================

                Section::make('Orçamento')
                    ->description(
                        'Informações financeiras acordadas com o cliente.'
                    )
                    ->icon('heroicon-o-banknotes')
                    ->schema([

                        TextInput::make('total_amount')
                            ->label('Valor total do pedido')
                            ->numeric()
                            ->prefix('R$')
                            ->minValue(0)
                            ->maxValue(99999999.99)
                            ->step(0.01)
                            ->helperText(
                                'Informe o valor final, incluindo a entrega quando aplicável.'
                            ),

                        Textarea::make('notes')
                            ->label('Observações internas')
                            ->placeholder(
                                'Informações sobre o orçamento, produção, pagamento e atendimento...'
                            )
                            ->rows(5)
                            ->maxLength(5000)
                            ->columnSpanFull(),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            ]);
    }
}
