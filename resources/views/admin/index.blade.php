@extends('admin.layout.blank')

@section('inline_css_cdn')

@endsection


@push('inline_css')

@endpush

@section('page_title')
Dashboard
@endsection

@section('page_heading')
{{-- <h1 class="mt-4">
    Dashboard
</h1> --}}

@endsection


@section('content')

<div class="row">


    <div class="col-xl-5 col-md-5">
        <div class="card card-outline-default mb-4">

            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        {{-- <strong>Total</strong> --}}
                        <h5>Total No. of Yello Taxi User Feedabck</h5>
                    </div>
                    <div class="col-12 text-right">
                        <h2 class="text-danger">{{ $total_yellow_taxi_feedback }}</h2>

                    </div>
                </div>

            </div>

        </div>
    </div>
    <div class="col-xl-5 col-md-5">
        <div class="card card-outline-info mb-4">

            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        {{-- <strong>Total</strong> --}}
                        <h5>Total No. of Auto Rickshaw User Feedabck</h5>
                    </div>
                    <div class="col-12 text-right">
                        <h2 class="text-danger">{{$total_auto_rickshaw_feedback}}</h2>

                    </div>
                </div>

            </div>

        </div>
    </div>

    <div class="col-xl-12 col-md-12">
        <div class="card card-outline-default mb-4">

            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        {{-- <strong>Total</strong> --}}
                        <h5>Graph</h5>
                    </div>
                    <div class="col-12 text-right">
                        <canvas id="myChart" width="400" height="100"></canvas>

                    </div>
                </div>

            </div>

        </div>
    </div>

    <div class="col-xl-12 col-md-12">
        <div class="card card-outline-warning mb-4">

            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        {{-- <strong>Total</strong> --}}
                        <h5>Top 10 Yello Taxi User Feedabck</h5>
                    </div>
                    <div class="col-12 text-right">
                        {{-- <h2 class="text-danger">{{$yellow_taxi}}</h2> --}}


                        <div class="table-responsive">
                            <table class="table table-bordered" id="groupMaster" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th width="10px">SL</th>
                                        <th width="150px" class="text-left">Name</th>
                                        <th width="70px" class="text-center">Phone</th>

                                        <th width="70px" class="text-center">Pincode</th>
                                        <th width="70px" class=" text-left">Vehicle code</th>
                                        <th width="70px" class="text-left">License No.</th>

                                        <th width="70px" class="text-center">Total Score</th>
                                        <th width="80px" class="text-nowrap dt-action text-center">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($yellow_taxi as $key=> $item)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td class="text-left">{{ $item->name }}</td>
                                        <td class="text-left">{{ $item->phone }}</td>
                                        <td class="text-center">{{ $item->pincode }}</td>
                                        <td class="text-left">{{ $item->vehicle_code }}</td>
                                        <td class="text-left">{{ $item->license }}</td>
                                        <td class="text-center">{{ $item->total }}</td>
                                        <td class="text-center text-nowrap dt-action text-cente">
                                            <a href="{{ route('admin.driver.show', encodeC($item->id))  }}">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>

                                    @empty
                                    <tr>
                                        <td>No user found.</td>
                                    </tr>
                                    @endforelse

                                </tbody>


                            </table>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>







    <div class="col-xl-12 col-md-12">
        <div class="card card-outline-primary mb-4">

            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        {{-- <strong>Total</strong> --}}
                        <h5>Top 10 Auto Rickshaw User Feedabck </h5>
                    </div>
                    <div class="col-12 text-right">
                        {{-- <h2 class="text-danger">{{$yellow_taxi}}</h2> --}}


                        <div class="table-responsive">
                            <table class="table table-bordered" id="groupMaster" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th width="10px">SL</th>
                                        <th width="150px" class="text-left">Name</th>
                                        <th width="70px" class="text-center">Phone</th>

                                        <th width="70px" class="text-center">Pincode</th>
                                        <th width="70px" class=" text-left">Vehicle code</th>
                                        <th width="70px" class="text-left">License No.</th>

                                        <th width="70px" class="text-center">Total Score</th>
                                        <th width="80px" class="text-nowrap dt-action text-center">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($auto_rickshaw as $key=> $item)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td class="text-left">{{ $item->name }}</td>
                                        <td class="text-left">{{ $item->phone }}</td>
                                        <td class="text-center">{{ $item->pincode }}</td>
                                        <td class="text-left">{{ $item->vehicle_code }}</td>
                                        <td class="text-left">{{ $item->license }}</td>
                                        <td class="text-center">{{ $item->total }}</td>
                                        <td class="text-center text-nowrap dt-action text-cente">
                                            <a href="{{ route('admin.driver.show', encodeC($item->id))  }}">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>

                                    @empty
                                    <tr>
                                        <td>No user found.</td>
                                    </tr>
                                    @endforelse

                                </tbody>


                            </table>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection

@section('inline_js_cdn')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.4.1/chart.min.js" crossorigin="anonymous"></script>
{{-- <script src="assets/demo/chart-area-demo.js"></script> --}}
@endsection


@push('inline_js')
<script>
    // Area Chart Example
    var ctx = document.getElementById( "myChart" );
    var myLineChart = new Chart( ctx, {
        type: 'line',
        data: {
            labels: [ "Mar 1", "Mar 2", "Mar 3", "Mar 4", "Mar 5", "Mar 6", "Mar 7", "Mar 8", "Mar 9", "Mar 10",
                "Mar 11", "Mar 12", "Mar 13"
            ],
            datasets: [ {
                label: "Sessions",
                lineTension: 0.3,
                backgroundColor: "rgba(2,117,216,0.2)",
                borderColor: "rgba(2,117,216,1)",
                pointRadius: 5,
                pointBackgroundColor: "rgba(2,117,216,1)",
                pointBorderColor: "rgba(255,255,255,0.8)",
                pointHoverRadius: 5,
                pointHoverBackgroundColor: "rgba(2,117,216,1)",
                pointHitRadius: 50,
                pointBorderWidth: 2,
                data: [ 10000, 30162, 26263, 18394, 18287, 28682, 31274, 33259, 25849, 24159, 32651,
                    31984, 38451
                ],
            } ],
        },
        options: {
            scales: {
                xAxes: [ {
                    time: {
                        unit: 'date'
                    },
                    gridLines: {
                        display: false
                    },
                    ticks: {
                        maxTicksLimit: 7
                    }
                } ],
                yAxes: [ {
                    ticks: {
                        min: 0,
                        max: 40000,
                        maxTicksLimit: 5
                    },
                    gridLines: {
                        color: "rgba(0, 0, 0, .125)",
                    }
                } ],
            },
            legend: {
                display: false
            }
        }
    } );

</script>
@endpush
