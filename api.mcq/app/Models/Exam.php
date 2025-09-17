<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;
    protected $primaryKey = 'exam_id';
    protected $fillable = [ 'exam_name','category_id','total_marks' , 'total_questions','thumbnail','duration' , 'status' ];
    public function exam(){
        return $this->hasMany(Question::class,'exam_id');
    }
    public function question(){
        return $this->hasMany(Question::class,'exam_id');
    }
    public function category(){
        return $this->belongsTo(Category::class, 'category_id');
    }
    
}
