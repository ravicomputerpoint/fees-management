<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use App\Models\Grade;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = Payment::with(['student','grade'])->get();
        return view('payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $invoiceNo = $this->generateInvoiceNo();
        $latestAcademic = Academic::latest()->first();

        return view('payments.create', [
            'students' => Student::all(),
            'grades' => Grade::all(),
            'academics' => Academic::all(),
            'latestAcademic' => $latestAcademic,
            'invoice_no' => $invoiceNo
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ✅ Validation
        $request->validate([
            'date' => 'required|date',
            'academic_id' => 'required',
            'grade_id' => 'required',
            'student_id' => 'required',
            'amount' => 'required|numeric|min:1'
        ]);

        // ✅ Payment Save
        $payment = Payment::create([
            'invoice_no' => $this->generateInvoiceNo(),
            'date'       => $request->date,
            'academic_id'=> $request->academic_id,
            'grade_id'   => $request->grade_id,
            'student_id' => $request->student_id,
            'amount'     => $request->amount,
            'description'=> $request->description,
        ]);

        // // ✅ Student fetch
        // $student = Student::find($request->student_id);

        // if ($student && $student->mobile) {

        //     $message = "Dear Parent, Payment of Rs {$payment->amount} received for {$student->name}. Invoice: {$payment->invoice_no}. Thank you.";

        //     $this->sendSMS($student->mobile, $message);
        // }

        return redirect()->route('payments.show',$payment->id)
            ->with('success', 'Payment Added Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        $payment->load(['student', 'grade', 'academic']);

        return view('payments.show', compact('payment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment)
    {
        return view('payments.edit', [
            'payment' => $payment,
            'students' => Student::all(),
            'grades' => Grade::all(),
            'academics' => Academic::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        // ✅ Validation
        $request->validate([
            'date' => 'required|date',
            'academic_id' => 'required',
            'grade_id' => 'required',
            'student_id' => 'required',
            'amount' => 'required|numeric|min:1'
        ]);

        // ❗ Invoice change nahi karna (readonly hai)
        $payment->update([
            'date'       => $request->date,
            'academic_id'=> $request->academic_id,
            'grade_id'   => $request->grade_id,
            'student_id' => $request->student_id,
            'amount'     => $request->amount,
            'description'=> $request->description,
        ]);

        return redirect()->route('payments.index')
            ->with('success', 'Payment Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        //
    }

    public function generateInvoiceNo()
    {
        $last = Payment::latest()->first();

        if (!$last) {
            return 'INV-0001';
        }

        $number = (int) str_replace('INV-', '', $last->invoice_no);
        return 'INV-' . str_pad($number + 1, 4, '0', STR_PAD_LEFT);
    }

    public function getPayments($id)
    {
        $student = Student::with('grade')->findOrFail($id);

        $payments = Payment::where('student_id', $id)->get();

        // ✅ Total Paid
        $paidFees = $payments->sum('amount');

        // ✅ Total Fees (fees + exam_fees)
        $totalFees = ($student->grade->fees ?? 0) + ($student->grade->exam_fees ?? 0);

        return response()->json([
            'student' => $student,
            'payments' => $payments,
            'paid_fees' => $paidFees,
            'total_fees' => $totalFees,
        ]);
    }

    public function getReports()
    {
        $academics = Academic::all();
        $grades = Grade::all();
        $latestAcademic = Academic::latest()->first();
        return view('payments.report',compact('academics','grades','latestAcademic'));
    }

    public function printReports($academic_id, $grade_id)
    {
        $students = \App\Models\Student::with('grade')
            ->where('academic_id', $academic_id)
            ->where('grade_id', $grade_id)
            ->get();

        $report = [];

        foreach ($students as $student) {

            $payments = \App\Models\Payment::where('student_id', $student->id)->get();

            $paid = $payments->sum('amount');

            $total = ($student->grade->fees ?? 0) + ($student->grade->exam_fees ?? 0);

            $due = $total - $paid;

            $report[] = [
                'roll_no' => $student->roll_no,
                'name' => $student->name,
                'father' => $student->father,
                'total' => $total,
                'paid' => $paid,
                'due' => $due,
            ];
        }

        return view('payments.report', [
            'report' => $report,
            'academics' => \App\Models\Academic::all(),
            'grades' => \App\Models\Grade::all(),
            'selected_academic' => $academic_id,
            'selected_grade' => $grade_id,
        ]);
    }

    // private function sendSMS($mobile, $message)
    // {
    //     return Http::withHeaders([
    //         'authorization' => env('FAST2SMS_API_KEY'),
    //         'accept' => 'application/json',
    //     ])->post('https://www.fast2sms.com/dev/bulkV2', [
    //         'route' => 'q',
    //         'message' => $message,
    //         'language' => 'english',
    //         'numbers' => $mobile,
    //     ]);
    // }
}
