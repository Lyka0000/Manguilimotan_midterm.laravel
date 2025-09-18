<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Authors extends Model
{
    use HasFactory;
    
    protected $fillable = ['name'];

    public function authors()
    {
        return $this->hasOne(Authors::class);
    }

    public function books()
    {
        return $this->hasMany(Books::class);
    }
}
