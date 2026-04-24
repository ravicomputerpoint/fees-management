@extends('layouts.app')

{{-- @section('content_header_title')
    Print All Students Marksheet By Grade
@endsection

@section('content_body')
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Grade Name</th>
                <th>Third Monthly Print</th>
                <th>Half Yearly Print</th>
                <th>Yearly Print</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($grades as $grade)
                <tr>
                    <th>{{$grade->name}}</th>
                    <td>
                        <a href="/print/third/{{$grade->id}}" class="btn btn-danger">
                            <i class="fa fa-print"></i>
                        </a>
                    </td>
                    <td>
                        <a href="/print/half/{{$grade->id}}" class="btn btn-warning">
                            <i class="fa fa-print"></i>
                        </a>
                    </td>
                    <td>
                        <a href="/print/yearly/{{$grade->id}}" class="btn btn-success">
                            <i class="fa fa-print"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection --}}

@section('content_header_title')
    Grades Management
@endsection

@section('content_body')
    <table class="table table-bordered" id="myTable">
        <thead>
            <tr>
                <th>Academic Year</th>
                <th>Name</th>
                <th>Fees</th>
                <th>Exam Fees</th>
                <th>Show</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($grades as $grade)
                <tr>
                    <td>{{$grade->academic->name}}</td>
                    <td>{{$grade->name}}</td>
                    <td>{{$grade->fees}}</td>
                    <td>{{$grade->exam_fees}}</td>
                    <td>
                        <a href="{{route('grades.show',$grade->id)}}" class="btn btn-info">Show</a>
                    </td>
                    <td>
                        <a href="{{route('grades.edit',$grade->id)}}" class="btn btn-warning">Edit</a>
                    </td>
                    <td>
                        <form action="{{route('grades.destroy',$grade->id)}}" method="post">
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