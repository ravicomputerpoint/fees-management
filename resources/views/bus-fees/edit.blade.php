@extends('layouts.app')

@section('content_header_title')
    Edit Bus Fees
@endsection

@section('content_body')
    <form action="{{ route('bus-fees.update', $bus_fee) }}" method="post">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Route</label>
            <input type="text" class="form-control" value="{{$bus_fee->route}}" readonly>
        </div>

        <div class="form-group">
            <label>Amount</label>
            <input type="number" 
                name="amount" 
                class="form-control" 
                value="{{$bus_fee->amount}}" 
                min="0">
        </div>

        <input type="submit" value="Update" class="btn btn-warning">
    </form>
@endsection