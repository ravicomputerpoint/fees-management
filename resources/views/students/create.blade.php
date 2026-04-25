@extends('layouts.app')

@section('content_header_title')
    Add New Student 
@endsection

@section('content_body')
    <form action="{{route('students.store')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="academic_id">Academic Year</label>
                    <select name="academic_id" id="academic_id" class="form-control">
                        <option value="">Select</option>
                        @foreach($academics as $a)
                            <option value="{{ $a->id }}"
                                {{ isset($latestAcademic) && $a->id == $latestAcademic->id ? 'selected' : '' }}>
                                {{ $a->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3">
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
            <div class="col-md-3">
                <div class="form-group">
                    <label for="excel_file">Upload Excel File</label>
                    <input type="file" name="excel_file" id="excel_file" class="form-control">
                </div>
            </div>
            <div class="col-md-3">
                <label for="save">Action</label>
                <input type="submit" value="Save" class="btn btn-primary form-control">
            </div>
        </div>
    </form>
@endsection