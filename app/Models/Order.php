<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_email',
        'file_path',
        'service_type',
        'color',
        'paper_size',
        'copies',
        'notes',
        'status',
    ];
}
