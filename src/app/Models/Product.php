<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Review;
use App\Models\User;

class Product extends Model
{
    use HasFactory;
    protected $fillable=['product_number','product_name'];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
