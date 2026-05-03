@extends('layouts.app')

@section('content_header_title')
    Dashboard
@endsection

@section('content_body')
    <div class="row">
        <!-- Total Students -->
        <div class="col-lg-3 col-md-6 col-sm-12">
            <x-adminlte-card title="Total Students" theme="primary" icon="fas fa-user">
                <h3>{{ $totalStudents }}</h3>
            </x-adminlte-card>
        </div>

        <!-- Total Fees -->
        <div class="col-lg-3 col-md-6 col-sm-12">
            <x-adminlte-card title="Total Fees" theme="info" icon="fas fa-wallet">
                <h3>₹ {{ $totalFeesAll }}</h3>
            </x-adminlte-card>
        </div>

        <!-- Total Paid -->
        <div class="col-lg-3 col-md-6 col-sm-12">
            <x-adminlte-card title="Total Paid" theme="success" icon="fas fa-check-circle">
                <h3>₹ {{ $totalPaid }}</h3>
            </x-adminlte-card>
        </div>

        <!-- Total Dues -->
        <div class="col-lg-3 col-md-6 col-sm-12">
            <x-adminlte-card title="Total Dues" theme="danger" icon="fas fa-exclamation-circle">
                <h3>₹ {{ $totalDues }}</h3>
            </x-adminlte-card>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-lg-12">
            <x-adminlte-card title="Grade Wise Students" theme="secondary" icon="fas fa-chart-bar">
                <canvas id="salesChart" height="120"></canvas>
            </x-adminlte-card>
        </div>
    </div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Students',
                data: @json($values),
                borderWidth: 1
            }]
        }
    });
});
</script>
@endpush
