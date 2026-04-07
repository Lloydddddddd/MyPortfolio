<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = [
        'name',
        'user_id',
        'category',
        'image',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}