@extends('layouts.app')

@section('content_header_title')
    Students Management
@endsection

@section('content_body')
    <table class="table table-dark table-bordered" id="myTable">
        <thead>
            <tr>
                <th>Academic Year</th>
                <th>Grade</th>
                <th>Roll No.</th>
                <th>Name</th>
                <th>Father</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{$student->academic->name}}</td>
                    <td>{{$student->grade->name}}</td>
                    <td>{{$student->roll_no}}</td>
                    <td>{{$student->name}}</td>
                    <td>{{$student->father}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection