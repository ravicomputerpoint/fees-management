@extends('layouts.app')

@section('content_header_title')
    Edit Academic Year
@endsection

@section('content_body')
    <form action="{{route('academics.update',$academic->id)}}" method="post">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="name">Academic year name</label>
            <input type="text" class="form-control" name="name" id="name" value="{{$academic->name}}">
        </div>
        <input type="submit" value="Save" class="btn btn-primary">
    </form>
@endsection