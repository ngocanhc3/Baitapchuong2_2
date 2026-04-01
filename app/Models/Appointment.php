<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    use HasFactory;

    protected $table = 'appointments'; // thêm cho chắc (không bắt buộc)

    protected $fillable = [
        'customer_id',
        'date',
        'time'
    ];

    // Quan hệ: 1 lịch thuộc 1 khách
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}