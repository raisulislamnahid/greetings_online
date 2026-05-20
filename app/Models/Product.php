<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes , HasFactory;
    protected $guarded = [];
    //protected $fillable = ['title', 'qty'];

    public function get_images(){
        return $this->hasMany(ProductImage::class, 'product_id', 'id');
    }

    public function subCategory(){
        return $this->hasMany(ProductCategory::class, 'product_id', 'id');
    }













    

}
