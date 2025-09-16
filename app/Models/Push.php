<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Push extends Model
{
    use HasFactory;
    protected $table = "pushs";
    protected $fillable = [
        'title', 'content', 'status', 'user_id'
    ];
}
