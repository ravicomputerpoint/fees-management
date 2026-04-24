<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['academic_id','grade_id','roll_no','name','father','mother','mobile','address','is_bus'];

    public function academic()
    {
        return $this->belongsTo(Academic::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }
}
