<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = ['academic_id','name','fees','exam_fees'];

    public function academic()
    {
        return $this->belongsTo(Academic::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
