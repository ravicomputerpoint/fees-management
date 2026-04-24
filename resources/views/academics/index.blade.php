@extends('layouts.app')

@section('content_header_title')
    Manage Academics Years
@endsection

@section('content_body')
    <table class="table table-dark table-bordered">
        <thead>
            <tr>
                <th>Sr No.</th>
                <th>Name</th>
                <th>Show</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($academics as $academic)
                <tr>
                    <td>{{$academic->id}}</td>
                    <td>{{$academic->name}}</td>
                    <td>
                        <a href="{{route('academics.show',$academic->id)}}" class="btn btn-info">Show</a>
                    </td>
                    <td>
                        <a href="{{route('academics.edit',$academic->id)}}" class="btn btn-warning">Edit</a>
                    </td>
                    <td>
                        <form action="{{route('academics.destroy',$academic->id)}}" method="post">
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