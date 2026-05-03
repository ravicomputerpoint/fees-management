@extends('layouts.app')

@section('content_header_title')
    Bus Fees Show
@endsection

@section('content_body')
    <table class="table table-dark table-bordered">
        <tr>
            <th>Route Name</th>
            <td>{{$bus_fee->route}}</td>
        </tr>
        <tr>
            <th>Amount</th>
            <td>{{$bus_fee->amount}}</td>
        </tr>
    </table>
    <a href="{{route('bus-fees.index')}}" class="btn btn-danger">Back</a>
@endsection