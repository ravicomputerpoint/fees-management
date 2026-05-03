<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusPayment extends Model
{
    protected $fillable = ['invoice_no','academic_id','grade_id','student_id','date','amount','description'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function academic()
    {
        return $this->belongsTo(Academic::class);
    }
}
