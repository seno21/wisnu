<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Citizen extends Model
{
    protected $fillable = ['name', 'house_number', 'phone', 'no_kk', 'status'];

    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }
}
