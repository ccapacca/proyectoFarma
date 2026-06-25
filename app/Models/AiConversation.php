<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiConversation extends Model
{
    protected $fillable = ['user_id', 'message', 'response', 'is_emergency'];

    protected $casts = ['is_emergency' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
}
