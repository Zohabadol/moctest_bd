<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;
    protected $primaryKey = 'answer_id';
    protected $fillable = ['user_id',   'question_id' ,'exam_id',"selected_option"];
    public function exam(){
        return $this->hasMany(Question::class,'exam_id');
    }
    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
     // i have exam id in examlist and i want to show exam name for using exam id 
     public function examName(){
        return $this->belongsTo(Exam::class,'exam_id') ;
    }
}
