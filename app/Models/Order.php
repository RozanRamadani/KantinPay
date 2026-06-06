<?php

namespace App\Models;

use App\Models\OrderItem;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'vendor_id',
        'user_id',
        'customer_name',
        'customer_email',
        'payment_method',
        'payment_status',
        'payment_reference',
        'order_status',
        'total',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Get the CSS class for the order status badge.
     */
    public function getStatusBadgeClass(): string
    {
        return match ($this->order_status) {
            'PENDING' => 'status-pending',
            'DIPROSES' => 'status-diproses',
            'SIAP_DIAMBIL' => 'status-siap',
            'SELESAI' => 'status-selesai',
            default => 'status-pending',
        };
    }

    /**
     * Get the human-readable label for the order status.
     */
    public function getStatusLabel(): string
    {
        return match ($this->order_status) {
            'PENDING' => 'Menunggu',
            'DIPROSES' => 'Diproses',
            'SIAP_DIAMBIL' => 'Siap Diambil',
            'SELESAI' => 'Selesai',
            default => 'Menunggu',
        };
    }

    /**
     * Get the progress percentage for the order status.
     */
    public function getStatusProgress(): int
    {
        return match ($this->order_status) {
            'PENDING' => 25,
            'DIPROSES' => 50,
            'SIAP_DIAMBIL' => 75,
            'SELESAI' => 100,
            default => 0,
        };
    }

    /**
     * Get the next valid status transition.
     */
    public function getNextStatus(): ?string
    {
        return match ($this->order_status) {
            'PENDING' => 'DIPROSES',
            'DIPROSES' => 'SIAP_DIAMBIL',
            'SIAP_DIAMBIL' => 'SELESAI',
            default => null,
        };
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
