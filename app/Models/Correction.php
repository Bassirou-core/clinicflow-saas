<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Correction extends Model
{
    protected $fillable = ['type', 'sujet_id', 'user_id', 'motif', 'avant', 'ancien_code'];

    protected $casts = ['avant' => 'array'];

    public function auteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
