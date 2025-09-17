<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
   
    // protected $table = 'categories';
    protected $primaryKey = 'category_id';
    protected $fillable = ['category_name','parent_id','status','thumbnail'];
    // Define the relationship to get child categories
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id', 'category_id')->select('category_id', 'category_name', 'parent_id');
    }
    public function child()
    {
        return $this->hasMany(Category::class, 'parent_id')->with('child');
      }
      public function childss()
    {
        return $this->hasMany(Category::class, 'parent_id', 'category_id');
    }
    public function exam(){
        return $this->hasMany(Question::class,'category_id');
    }
    public function examList(){
        return $this->hasMany(Exam::class,'category_id');
    }
    // public function question(){
    //     return $this->hasMany(Question::class,'category_id');
    // }
    public function parent()
{
    return $this->belongsTo(Category::class, 'parent_id');
}
public function getRootParent()
{
    $category = $this;
    while ($category->parent) {
        $category = $category->parent;
    }
    return $category;
}
}
