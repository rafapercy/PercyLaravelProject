<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{

    use HasFactory;

    protected $fillable = [
        'user_id', 
        'post_id', 
        'borrowed_at', 
        'returned_at',
        'approved_at',
        'status',
    ];

     protected $casts = [
    'borrowed_at' => 'datetime',
    'returned_at' => 'datetime',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

     public function user()
    {
        return $this->belongsTo(User::class);
    }

}


