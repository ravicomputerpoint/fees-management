@extends('adminlte::page')

@section('title', 'Add Bus Payment')

@section('content_header')
    <h1>Add Payment</h1>
@stop

@section('content')

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info">
                <h4 class="card-title">Receive Bus Fees</h4>
            </div>
            <div class="card-body">

                <form action="{{ route('bus-payments.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 mt-3">
                            <label>Invoice</label>
                            <input type="text" class="form-control" value="{{ $invoice_no }}" readonly>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control"
                                value="{{ old('date', now()->format('Y-m-d')) }}">
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Academic</label>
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

                        <div class="col-md-6 mt-3">
                            <label>Grade</label>
                            <select name="grade_id" id="grade_id" class="form-control">
                                <option value="">Select</option>
                                @foreach($grades as $g)
                                    <option value="{{ $g->id }}">{{ $g->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Student</label>
                            <select name="student_id" id="student_id" class="form-control select2" disabled>
                                <option value="">Select Student</option>
                                @foreach($students as $s)
                                <option 
                                    value="{{ $s->id }}"
                                    data-grade="{{ $s->grade_id }}"
                                    data-academic="{{ $s->academic_id }}"
                                >
                                    {{ $s->name }} ({{ $s->roll_no }})
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Father</label>
                            <input type="text" class="form-control" id="father" readonly>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Mother</label>
                            <input type="text" class="form-control" id="mother" readonly>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Address</label>
                            <input type="text" class="form-control" id="address" readonly>
                        </div>

                        
                        <div class="col-md-6 mt-3">
                            <label>Mobile No.</label>
                            <input type="text" class="form-control" id="mobile" readonly>
                        </div>

                        
                        <div class="col-md-6 mt-3">
                            <label>Bus Service</label>
                            <input type="text" class="form-control" id="is_bus" readonly>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Amount</label>
                            <input type="number" name="amount" class="form-control" required>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Description</label>
                            <input type="text" name="description" class="form-control">
                        </div>

                        <div class="col-md-6 mt-3">
                            <button class="btn btn-success">Save Payment</button>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="col-md-6">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-dark">
                        <h4 class="card-title">Bus Payments & Dues</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <tr>
                                <th>Total Bus Fees</th>
                                <th id="total_fees"></th>
                            </tr>
                            <tr>
                                <th>Paid Fees</th>
                                <th id="paid_fees"></th>
                            </tr>
                            <tr>
                                <th>Final Dues</th>
                                <th id="final_dues"></th>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-secondary">
                        <h4 class="card-title">Previous Bus Payments</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody id="previousPayments"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@stop

{{-- CSS --}}
@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@stop

{{-- JS --}}
@section('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

$(document).ready(function() {

    let originalOptions = $('#student_id').html();

    // ✅ Select2 init
    $('#student_id').select2({
        placeholder: "Search Student...",
        allowClear: true,
        width: '100%'
    });

    let academic = $('#academic_id');
    let grade = $('#grade_id');
    let student = $('#student_id');

    // 🔹 Filter Students
    function filterStudents() {

        let a = academic.val();
        let g = grade.val();

        // 🔄 restore original list
        $('#student_id').html(originalOptions);

        // ❌ agar grade select nahi hai → disable student
        if (!g) {
            $('#student_id')
                .html('<option value="">Select Student</option>')
                .prop('disabled', true);

            student.val(null).trigger('change');
            $('#previousPayments').html("");
            return;
        }

        // ✅ grade select hai → enable student dropdown
        student.prop('disabled', false);

        let options = '<option value="">Select Student</option>';

        $('#student_id option').each(function() {

            let opt = $(this);

            if (opt.val() === "") return;

            let okA = opt.data('academic') == a;
            let okG = opt.data('grade') == g;

            if ((a === "" || okA) && okG) {
                options += `<option value="${opt.val()}">${opt.text()}</option>`;
            }
        });

        $('#student_id').html(options);

        student.val(null).trigger('change');
        $('#previousPayments').html("");
    }
    // 🔹 Fetch payments
    function loadPayments() {

    let id = student.val();
    let tbody = $('#previousPayments');

    tbody.html("Loading...");

    if (!id) return;

    fetch(`/get-bus-payments/${id}`)
    .then(res => res.json())
    .then(data => {

        let s = data.student;

        // ✅ Student details
        $('#father').val(s.father ?? '');
        $('#mother').val(s.mother ?? '');
        $('#address').val(s.address ?? '');
        $('#mobile').val(s.mobile ?? '');
        $('#is_bus').val(s.is_bus == 1 ? 'Yes' : 'No');

        // ✅ Fees calculation
        let totalFees = data.total_fees || 0;
        let paidFees = data.paid_fees || 0;
        let finalDues = totalFees - paidFees;

        $('#total_fees').text(totalFees);
        $('#paid_fees').text(paidFees);
        $('#final_dues').text(finalDues);

        // ✅ Payments table
        tbody.html("");

        if (data.payments.length === 0) {
            tbody.html(`<tr><td colspan="3">No Data</td></tr>`);
            return;
        }

        data.payments.forEach(p => {

            let d = new Date(p.date).toLocaleDateString('en-GB');

            tbody.append(`
                <tr>
                    <td>${d}</td>
                    <td>${p.description ?? ''}</td>
                    <td>${p.amount}</td>
                </tr>
                `);
            });

        })
        .catch(() => {
            tbody.html(`<tr><td colspan="3">Error loading data</td></tr>`);
        });
    }

    // 🔹 Events
    academic.on('change', filterStudents);
    grade.on('change', filterStudents);
    student.on('change', loadPayments);

});

</script>
@stop