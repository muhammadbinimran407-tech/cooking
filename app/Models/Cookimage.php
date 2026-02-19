<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cookimage extends Model
{
    /** @use HasFactory<\Database\Factories\CookimageFactory> */
    use HasFactory;
    public function cook(){
        return $this->belongsTo(Cook::class, 'cook_id');


    }
}
