@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        Grafik Tamu
                    </div>

                    <div class="card-body">
                        <canvas id="chart" class="chartjs" data-height="500"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('/vendor/libs/chartjs/chartjs.js') }}"></script>
    <script type="text/javascript">
        var chart = new Chart(document.getElementById('chart'), {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [{
                    data: @json($data),
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
@endpush
