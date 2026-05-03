@extends('layouts.app')

@section('content_header_title')
    Bus Fees Management
@endsection

@section('content_body')
    <table class="table table-dark table-striped table-bordered" id="myTable">
        <thead>
            <tr>
                <th>Sr</th>
                <th>Route</th>
                <th>Amount</th>
                <th>Show</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($buses as $bus)
                <tr>
                    <td>{{$bus->id}}</td>
                    <td>{{$bus->route}}</td>
                    <td>{{$bus->amount}}</td>
                    <td>
                        <a href="{{route('bus-fees.show',$bus->id)}}" class="btn btn-info">Show</a>
                    </td>
                    <td>
                        <a href="{{route('bus-fees.edit',$bus->id)}}" class="btn btn-warning">Edit</a>
                    </td>
                    <td>
                        <form action="{{route('bus-fees.destroy',$bus->id)}}" method="post">
                            @csrf
                            @method('DELETE')
                            <input type="submit" value="Delete" class="btn btn-danger">
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection