@extends('layouts.app')

@section('content_header_title')
    Bus Report 
@endsection

@section('content_body')
    <div id="filters">
    <form method="GET" id="reportForm">
    <div class="row">
        <div class="col">        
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
            <input type="submit" value="🔍Search" class="btn btn-primary form-control">
        </div>
        <div class="col">
            <label for="action">Filters</label>
            <input type="checkbox" id="dues"> Only Due <input type="checkbox" id="paid"> Only Paid
        </div>
    </div>
    </form>
    </div>
    <hr>
    <table class="table table-striped table-bordered border-dark">
        <thead>
            <tr>
                <th>Roll No.</th>
                <th>Name</th>
                <th>Father</th>
                <th>Total Fees</th>
                <th>Paid Fees</th>
                <th>Due Fees</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($report))
                @foreach($report as $r)
                    <tr data-due="{{ $r['due'] }}" data-paid="{{ $r['paid'] }}">
                        <td>{{ $r['roll_no'] }}</td>
                        <td>{{ $r['name'] }}</td>
                        <td>{{ $r['father'] }}</td>
                        <td>{{ $r['total'] }}</td>
                        <td>{{ $r['paid'] }}</td>
                        <td>{{ $r['due'] }}</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>
@endsection

@section('js')
    <script>
        document.querySelector('#reportForm').addEventListener('submit', function(e) {
            e.preventDefault();

            let academic = document.getElementById('academic_id').value;
            let grade = document.getElementById('grade_id').value;

            if (!academic || !grade) {
                alert('Please select both Academic and Grade');
                return;
            }

            window.location.href = `/print-bus-reports/${academic}/${grade}`;
        });
    </script>
    <script>
        function applyFilter() {

            let onlyDue = document.getElementById('dues').checked;
            let onlyPaid = document.getElementById('paid').checked;

            let rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {

                let due = parseFloat(row.dataset.due);
                let paid = parseFloat(row.dataset.paid);

                let show = true;

                if (onlyDue && due <= 0) show = false;
                if (onlyPaid && due > 0) show = false;

                row.style.display = show ? '' : 'none';
            });
        }

        // 🔥 checkbox events
        document.getElementById('dues').addEventListener('change', applyFilter);
        document.getElementById('paid').addEventListener('change', applyFilter);
        </script>
@endsection


@section('css')
    <style>
@media print {

    /* ❌ Hide filters */
    #filters {
        display: none;
    }

    /* ❌ Hide buttons */
    button, input[type="submit"] {
        display: none;
    }

    /* ✅ Show print header */
    #printHeader {
        display: block;
    }

    /* Optional: clean look */
    body {
        margin: 20px;
    }

    table {
        font-size: 14px;
    }
}
</style>
@endsection