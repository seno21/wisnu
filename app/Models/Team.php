<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['name', 'position', 'photo', 'sort_order'];

    protected static function booted()
    {
        static::deleted(function ($team) {
            if ($team->photo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($team->photo);
            }
        });
    }
}
