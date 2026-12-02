<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentRow extends Model
{
    protected $table = 'payment_rows';

    protected $fillable = ['payer', 'amount', 'method', 'paid_on'];

    protected $casts = ['amount' => 'decimal:2', 'paid_on' => 'date'];
}
