<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'date_start',
        'date_end',
        'code',
        'status_id',
        'pickup_point_id',
        'user_id',
    ];

    public function user(){
        return $this->belongTo(User::class);
    }

    public function pickup_point(){
        return $this->belongTo(User::class);
    }

    public function order_details(){
        return $this->belongTo(User::class);
    }
}
