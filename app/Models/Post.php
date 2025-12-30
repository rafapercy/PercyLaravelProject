<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable =['title','body','brand', 'color', 'weight'];

    public function borrows()
{
    return $this->hasMany(Borrow::class);
}

    public function activeBorrow()
    { 
        return $this->hasOne(Borrow::class)->whereIn('status', ['pending', 'approved']);
    }
}
