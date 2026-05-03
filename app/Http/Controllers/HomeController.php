<?php

namespace App\Http\Controllers;

use App\Models\BusFees;
use App\Models\BusPayment;
use App\Models\Grade;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $students = Student::with('grade')->get();

        $totalStudents = $students->count();

        $totalDues = 0;
        $totalPaid = 0;
        $totalFeesAll = 0;

        foreach ($students as $student) {

            // ✅ Academic Fees
            $tuition = $student->grade->fees ?? 0;
            $exam = $student->grade->exam_fees ?? 0;

            $academicTotal = $tuition + $exam;

            // ✅ Bus Fees (only if is_bus = 1)
            $busTotal = 0;

            if ($student->is_bus == 1) {

                $busFee = BusFees::whereRaw(
                    'LOWER(TRIM(route)) = ?',
                    [strtolower(trim($student->address))]
                )->first();

                $busTotal = ($busFee->amount ?? 0) * 11;
            }

            // ✅ Final Total Fees
            $totalFees = $academicTotal + $busTotal;

            // ✅ Paid Amounts
            $paidAcademic = Payment::where('student_id', $student->id)->sum('amount');
            $paidBus = BusPayment::where('student_id', $student->id)->sum('amount');

            $paid = $paidAcademic + $paidBus;

            // ✅ Accumulate
            $totalFeesAll += $totalFees;
            $totalPaid += $paid;
            $totalDues += ($totalFees - $paid);
        }

        $grades = Grade::withCount('students')->get();

        $labels = $grades->pluck('name');
        $values = $grades->pluck('students_count');

        return view('home',compact('labels', 'values','totalStudents','totalFeesAll','totalPaid','totalDues'));
    }

}
