<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BalanceTopup extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'amount', 'proof', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
