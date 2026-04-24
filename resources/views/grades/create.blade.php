@extends('layouts.app')

@section('content_header_title')
    Create New Grade
@endsection

@section('content_body')
    <form action="{{route('grades.store')}}" method="post">
        @csrf
        <div class="form-group">
            <label for="academic_id">Academic Year</label>
            <select name="academic_id" id="academic_id" class="form-control">
                <option value="">--Select Academic Year--</option>
                @foreach ($academics as $academic)
                    <option value="{{$academic->id}}">{{$academic->name}}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="name">Grade Name</label>
            <input type="text" name="name" id="name" class="form-control">
        </div>
        <div class="form-group">
            <label for="fees">Fees</label>
            <input type="text" name="fees" id="fees" class="form-control">
        </div>
        <div class="form-group">
            <label for="exam_fees">Exam Fees</label>
            <input type="text" name="exam_fees" id="exam_fees" class="form-control">
        </div>
        <input type="submit" value="Save" class="btn btn-primary">
    </form>
@endsection