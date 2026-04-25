@extends('layouts.app')

@section('content_header_title')
    Edit Grade
@endsection

@section('content_body')
    <form action="{{route('grades.update',$grade->id)}}" method="post">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="academic_id">Academic Year</label>
            <select name="academic_id" id="academic_id" class="form-control">
                <option value="">--Select Academic Year--</option>
                @foreach ($academics as $academic)
                    <option value="{{$academic->id}}" {{$grade->academic_id == $academic->id ? 'selected' : ''}}>{{$academic->name}}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="name">Grade Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{$grade->name}}">
        </div>
        <div class="form-group">
            <label for="fees">Fees</label>
            <input type="text" name="fees" id="fees" class="form-control" value="{{$grade->fees}}">
        </div>
        <div class="form-group">
            <label for="exam_fees">Exam Fees</label>
            <input type="text" name="exam_fees" id="exam_fees" class="form-control" value="{{$grade->exam_fees}}">
        </div>
        <input type="submit" value="Update" class="btn btn-warning">
    </form>
@endsection