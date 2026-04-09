<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'address_id',
        'status',
        'subtotal',
        'total',
        'interstate_shipping',
        'mp_payment_id',
        'mp_preference_id',
        'pix_qr_code',
        'pix_qr_code_base64',
    ];

    protected function casts(): array
    {
        return [
            'interstate_shipping' => 'boolean',
            'subtotal'            => 'decimal:2',
            'total'               => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return match($this->status) {
            'pending'   => 'Aguardando Pagamento',
            'approved'  => 'Aprovado',
            'shipping'  => 'Enviando',
            'completed' => 'Finalizado',
            'cancelled' => 'Cancelado',
            default     => $this->status,
        };
    }

    public function statusColor(): string
    {
        return match($this->status) {
            'pending'   => 'yellow',
            'approved'  => 'blue',
            'shipping'  => 'purple',
            'completed' => 'green',
            'cancelled' => 'red',
            default     => 'gray',
        };
    }
}