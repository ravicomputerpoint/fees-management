@extends('layouts.app')

@section('title', 'Payments')

@section('content_header')
    <h1>Payments List</h1>
@stop

@section('content')

<a href="{{ route('payments.create') }}" class="btn btn-primary mb-3">Add Payment</a>

<table class="table table-bordered" id="myTable">
    <thead>
        <tr>
            <th>Invoice</th>
            <th>Date</th>
            <th>Student</th>
            <th>Roll No</th>
            <th>Grade</th>
            <th>Amount</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($payments as $payment)
        <tr>
            <td>{{ $payment->invoice_no }}</td>
            <td>{{ \Carbon\Carbon::parse($payment->date)->format('d-m-Y') }}</td>
            <td>{{ $payment->student->name ?? '' }}</td>
            <td>{{ $payment->student->roll_no ?? '' }}</td>
            <td>{{ $payment->grade->name ?? '' }}</td>
            <td>{{ $payment->amount }}</td>
            <td>
                <a href="{{ route('payments.show', $payment->id) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('payments.edit', $payment->id) }}" class="btn btn-warning btn-sm">Edit</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@stop
