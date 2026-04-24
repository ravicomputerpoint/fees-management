@extends('layouts.app')

@section('content_header_title')
    Show Academic Year
@endsection

@section('content_body')
    <table class="table table-dark table-bordered">
        <tr>
            <th>Academic Name</th>
            <th>{{$academic->name}}</th>
        </tr>
    </table>
    <hr>
    <a href="{{route('academics.index')}}" class="btn btn-info">Back</a>
@endsection