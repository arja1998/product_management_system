<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;



class Product extends Model
{       
  use SoftDeletes;
    protected $fillable = ['name','description','price','size','category_id','created_by','is_active'];

  public function user(){
    return $this->BelongsTo(User::class,'created_by');
  }
  public function category(){
    return $this->belongsTo(Category::class);
  }
  Public function sizes(){
    return $this->belongsToMany(Size::class);
  }

}
