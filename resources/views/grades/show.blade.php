@extends('layouts.app')

@section('content_header_title')
    Show Grade
@endsection

@section('content_body')
    <table class="table table-dark table-bordered">
        <tr>
            <th>Grade Name</th>
            <th>{{$grade->name}}</th>
        </tr>
    </table>
    <hr>
    <a href="{{route('grades.index')}}" class="btn btn-info">Back</a>
@endsection