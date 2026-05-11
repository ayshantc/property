<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class seller extends Model
{
    use HasFactory;
    protected $guarded = [];
     public function propertys()
    {
        return $this->hasMany(Property::class);
    }
}
