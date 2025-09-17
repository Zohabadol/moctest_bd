<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
  use HasFactory;
  protected $primaryKey  = 'question_id';
  protected $fillable = ['question','exam_id', 'difficulty_level', 'category_id', 'q_description'];
  public function option()
  {
      return $this->hasMany(Option::class,'question_id');
  }
  public function question()
  {
      return $this->belongsTo(Answer::class);
  }
  // category set 
  public function category(){
    return $this->belongsTo(Category::class,'category_id');
  } 
}
