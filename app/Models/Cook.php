<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;    
class Cook extends Model
{

use HasFactory;
//protected $fillable = [
   // 'name',
    //'price',
    //'description',
   // 'image',
//];
PROTECTED $guarded = [];

    public function images() {
        return $this->hasMany(Cookimage::class);
}


}