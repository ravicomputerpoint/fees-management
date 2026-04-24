@extends('layouts.app')

@section('content_header_title')
    Edit Grade
@endsection

@section('content_body')
    <form action="{{route('grades.update',$grade->id)}}" method="post">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Grade Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{$grade->name}}">
        </div>
        <input type="submit" value="Update" class="btn btn-warning">
    </form>
@endsection