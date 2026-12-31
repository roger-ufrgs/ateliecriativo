<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Order extends Model
{
    public const STATUSES = [
        'pending' => 'Pendente',
        'quoted' => 'Orçamento enviado',
        'approved' => 'Aprovado',
        'in_production' => 'Em produção',
        'ready' => 'Pronto para entrega',
        'delivered' => 'Entregue',
        'cancelled' => 'Cancelado',
    ];

    protected $fillable = [
        'customer_id',
        'order_number',
        'status',
        'desired_date',
        'total_amount',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'desired_date' => 'date',
            'total_amount' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
{
    return $this->hasMany(OrderItem::class);
}
}
