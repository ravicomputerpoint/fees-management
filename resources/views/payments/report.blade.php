@extends('layouts.app')

@section('content_header_title')
    Report 
@endsection

@section('content_body')
    <div class="row">
        <div class="col">
            <div class="form-group">
                <label for="academic_id">Academic Year</label>
                <select name="academic_id" id="academic_id" class="form-control">
                    <option value="">--Select Academic Year--</option>
                    @foreach ($academics as $academic)
                        <option value="{{$academic->id}}">{{$academic->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col">
            <div class="form-group">
                <label for="grade_id">Grade</label>
                <select name="grade_id" id="grade_id" class="form-control">
                    <option value="">--Select Grade--</option>
                    @foreach ($grades as $grade)
                        <option value="{{$grade->id}}">{{$grade->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col">
            <label for="action">Action</label>
            <input type="submit" value="Search" class="btn btn-primary form-contol">
        </div>
    </div>
@endsection