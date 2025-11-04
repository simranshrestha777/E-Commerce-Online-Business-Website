<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'order_number',
        'user_id',
        'total',
        'status',
        'name',
        'email',
        'phone',
        'address',
    ];

    /**
     * An Order belongs to a User (optional)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * An Order has many OrderItems
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
}
