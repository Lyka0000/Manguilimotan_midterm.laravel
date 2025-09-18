<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    use HasFactory;

    public function categories()
    {
        return $this->hasMany(Categories::class);
    }
}
