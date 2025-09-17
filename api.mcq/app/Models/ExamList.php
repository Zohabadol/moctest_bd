<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamList extends Model
{
    use HasFactory;
    protected $primaryKey = 'exam_list_id';
    protected $fillable = ['user_id', 'exam_id', 'score', 'total_questions', 'completed_at'];
    public function exam(){
        return $this->belongsTo(Exam::class,'exam_id');
    }
    // i have exam id in examlist and i want to show exam name for using exam id 
    public function examName(){
        return $this->belongsTo(Exam::class,'exam_id') ;
    }
    // relation make user and examlist 
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
