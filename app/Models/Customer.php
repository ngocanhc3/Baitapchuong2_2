<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Appointment;


class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers'; // thêm cho chắc

    protected $fillable = [
        'name'
    ];

    // 1 khách có nhiều lịch hẹn
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}