<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderTowing extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'car_type',
        'car_condition',
        'car_color',
        'nopol',
        'chassis_number',
        'receiver_name',
        'receiver_phone',
        'payment_requirement',
        'notes',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
