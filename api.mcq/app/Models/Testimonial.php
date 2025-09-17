<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;
    protected $primaryKey = 'testimonial_id';
    protected $fillable = ['name','position','rating','designation','status','comment','pic'];
}
