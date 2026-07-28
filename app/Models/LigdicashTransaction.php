<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigdicashTransaction extends Model
{
    protected $table = 'ligdicash_transactions';

    protected $fillable = [
        'order_id',
        'transaction_id',
        'items',
        'total_amount',
        'devise',
        'description',
        'customer',
        'customer_firstname',
        'customer_lastname',
        'customer_email',
        'store_name',
        'store_website_url',
        'cancel_url',
        'return_url',
        'callback_url',
        'token',
        'payment_url',
        'response_code',
        'response_text',
        'status',
        'response_data',
    ];

    protected $casts = [
        'items' => 'array',
        'response_data' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
