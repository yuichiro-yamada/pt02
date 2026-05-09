<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\User;

class Review extends Model
{
    use HasFactory;
    protected $fillable=['user_id','product_id','title','content'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function scopeReviewSearch($query,$keyword)
    {
        if(!empty($keyword)){
            $query->where('title','like','%'.$keyword.'%')
            ->orWhere('content', 'like', '%' . $keyword . '%')
                 ->orWhereHas('product', fn($q) => 
                     $q->where('product_name', 'like', "%{$keyword}%")
                 );
        }
        return $query;
    }
}
