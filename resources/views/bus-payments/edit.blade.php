@extends('adminlte::page')

@section('title', 'Edit Bus Payment')

@section('content_header')
    <h1>Edit Bus Payment</h1>
@stop

@section('content')

<form action="{{ route('bus-payments.update', $payment) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row">

        <!-- Invoice (readonly) -->
        <div class="col-md-3">
            <label>Invoice No</label>
            <input type="text" class="form-control" value="{{ $payment->invoice_no }}" readonly>
        </div>

        <!-- Date -->
        <div class="col-md-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control"
                   value="{{ old('date', \Carbon\Carbon::parse($payment->date)->format('Y-m-d')) }}" required>
        </div>

        <!-- Academic -->
        <div class="col-md-3">
            <label>Academic Year</label>
            <select name="academic_id" id="academic_id" class="form-control">
                <option value="">Select Academic</option>
                @foreach($academics as $a)
                <option value="{{ $a->id }}"
                    {{ $payment->academic_id == $a->id ? 'selected' : '' }}>
                    {{ $a->name }}
                </option>
                @endforeach
            </select>
        </div>

        <!-- Grade -->
        <div class="col-md-3">
            <label>Grade</label>
            <select name="grade_id" id="grade_id" class="form-control">
                <option value="">Select Grade</option>
                @foreach($grades as $g)
                <option value="{{ $g->id }}"
                    {{ $payment->grade_id == $g->id ? 'selected' : '' }}>
                    {{ $g->name }}
                </option>
                @endforeach
            </select>
        </div>

        <!-- Student -->
        <div class="col-md-4 mt-3">
            <label>Student</label>
            <select name="student_id" id="student_id" class="form-control">
                <option value="">Select Student</option>
                @foreach($students as $s)
                <option 
                    value="{{ $s->id }}"
                    data-grade="{{ $s->grade_id }}"
                    data-academic="{{ $s->academic_id }}"
                    {{ $payment->student_id == $s->id ? 'selected' : '' }}
                >
                    {{ $s->name }} ({{ $s->roll_no }})
                </option>
                @endforeach
            </select>
        </div>

        <!-- Amount -->
        <div class="col-md-4 mt-3">
            <label>Amount</label>
            <input type="number" name="amount" class="form-control"
                   value="{{ old('amount', $payment->amount) }}" required>
        </div>

        <!-- Description -->
        <div class="col-md-4 mt-3">
            <label>Description</label>
            <input type="text" name="description" class="form-control"
                   value="{{ old('description', $payment->description) }}">
        </div>

        <div class="col-md-12 mt-3">
            <button class="btn btn-success">Update Payment</button>
        </div>

    </div>
</form>

@stop

@section('js')
<script>
let academic = document.getElementById('academic_id');
let grade = document.getElementById('grade_id');
let students = document.querySelectorAll('#student_id option');

function filterStudents() {

    let academicId = academic.value;
    let gradeId = grade.value;
    let studentSelect = document.getElementById('student_id');

    students.forEach(function(option) {

        if (option.value === "") return;

        let matchAcademic = option.getAttribute('data-academic') === academicId;
        let matchGrade = option.getAttribute('data-grade') === gradeId;

        let shouldShow =
            (academicId === "" || matchAcademic) &&
            (gradeId === "" || matchGrade);

        option.style.display = shouldShow ? 'block' : 'none';
    });

    // ✅ Ensure selected student is visible
    let selectedOption = studentSelect.options[studentSelect.selectedIndex];

    if (selectedOption && selectedOption.style.display === 'none') {
        selectedOption.style.display = 'block';
    }
}

// trigger on load (IMPORTANT for edit)
window.onload = filterStudents;

academic.addEventListener('change', filterStudents);
grade.addEventListener('change', filterStudents);
</script>
@stop