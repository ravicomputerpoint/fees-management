@extends('adminlte::page')

@section('title', 'Payment Details')

@section('content_header')
    <h1>Payment Details</h1>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <h4>
            Subhagi Devi Inter College Madhuban - Mau
        </h4>
    </div>
    <div class="card-body">

        <p><b>Invoice:</b> {{ $bus_payment->invoice_no }}</p>
        <p><b>Date:</b> {{ \Carbon\Carbon::parse($bus_payment->date)->format('d-m-Y') }}</p>
        <p><b>Student:</b> {{ $bus_payment->student->name }}</p>
        <p><b>Roll No:</b> {{ $bus_payment->student->roll_no }}</p>
        <p><b>Grade:</b> {{ $bus_payment->grade->name }}</p>
        <p><b>Amount:</b> ₹{{ $bus_payment->amount }}</p>
        <p><b>Description:</b> {{ $bus_payment->description }}</p>

    </div>
    <div class="card-footer">
        <a href="{{ url()->previous() }}" class="btn btn-danger">Back</a>
    </div>
</div>

@stop