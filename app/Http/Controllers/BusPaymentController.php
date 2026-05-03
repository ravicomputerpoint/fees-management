<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use App\Models\BusFees;
use App\Models\BusPayment;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;

class BusPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = BusPayment::with(['student','grade'])->get();
        return view('bus-payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $invoiceNo = $this->generateInvoiceNo();
        $latestAcademic = Academic::latest()->first();

        return view('bus-payments.create', [
            'students' => Student::where('is_bus', 1)->get(),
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
        $payment = BusPayment::create([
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

        return redirect()->route('bus-payments.show',$payment->id)
            ->with('success', 'Payment Added Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(BusPayment $bus_payment)
    {
        $bus_payment->load(['student', 'grade', 'academic']);

        return view('bus-payments.show', compact('bus_payment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BusPayment $bus_payment)
    {
        return view('bus-payments.edit', [
            'payment' => $bus_payment,
            'students' => Student::where('is_bus', 1)->get(),
            'grades' => Grade::all(),
            'academics' => Academic::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BusPayment $bus_payment)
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
        $bus_payment->update([
            'date'       => $request->date,
            'academic_id'=> $request->academic_id,
            'grade_id'   => $request->grade_id,
            'student_id' => $request->student_id,
            'amount'     => $request->amount,
            'description'=> $request->description,
        ]);

        return redirect()->route('bus-payments.index')
            ->with('success', 'Payment Updated Successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BusPayment $busPayment)
    {
        //
    }
    

    public function generateInvoiceNo()
    {
        $last = BusPayment::latest()->first();

        if (!$last) {
            return 'BUS-INV-0001';
        }

        $number = (int) str_replace('BUS-INV-', '', $last->invoice_no);
        return 'BUS-INV-' . str_pad($number + 1, 4, '0', STR_PAD_LEFT);
    }

    public function getPayments($id)
    {
        $student = Student::findOrFail($id);

        // 🔹 Get bus fee based on route (address)
        $busFee = BusFees::whereRaw(
            'LOWER(TRIM(route)) = ?',
            [strtolower(trim($student->address))]
        )->first();

        // 🔹 Get payments
        $payments = BusPayment::where('student_id', $id)->get();

        $paidFees = $payments->sum('amount');

        // 🔹 Monthly × 11
        $totalFees = ($busFee->amount ?? 0) * 11;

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
        return view('bus-payments.report',compact('academics','grades','latestAcademic'));
    }

    public function printReports($academic_id, $grade_id)
    {
        $students = \App\Models\Student::with('grade')
            ->where('academic_id', $academic_id)
            ->where('grade_id', $grade_id)
            ->where('is_bus',1)
            ->get();

        $report = [];

        foreach ($students as $student) {

            $busFee = BusFees::whereRaw(
                'LOWER(TRIM(route)) = ?',
                [strtolower(trim($student->address))]
            )->first();

            $payments = \App\Models\BusPayment::where('student_id', $student->id)->get();

            $paid = $payments->sum('amount');

            $totalFees = ($busFee->amount ?? 0) * 11;

            $due = $totalFees - $paid;

            $report[] = [
                'roll_no' => $student->roll_no,
                'name' => $student->name,
                'father' => $student->father,
                'total' => $totalFees,
                'paid' => $paid,
                'due' => $due,
            ];
        }

        return view('bus-payments.report', [
            'report' => $report,
            'academics' => \App\Models\Academic::all(),
            'grades' => \App\Models\Grade::all(),
            'selected_academic' => $academic_id,
            'selected_grade' => $grade_id,
        ]);
    }
}
