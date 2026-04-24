@extends('layouts.app')

@section('content_header_title')
    Create Academic Year
@endsection

@section('content_body')
    <form action="{{route('academics.store')}}" method="post">
        @csrf
        <div class="form-group">
            <label for="name">Academic year name</label>
            <input type="text" class="form-control" name="name" id="name" placeholder="2027-28">
        </div>
        <input type="submit" value="Save" class="btn btn-primary">
    </form>
@endsection