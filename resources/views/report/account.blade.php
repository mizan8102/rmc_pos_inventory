@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-book"></i> Cash Book</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Cash Book</span>
      </div>
    </div>
  </div>

  {{-- Stats Card --}}
  <div class="card mb-4">
    <div class="card-header d-sm-flex align-items-center justify-content-between">
      <div class="mg-b-20 mg-sm-b-0">
        <h6 class="card-title mg-b-5 tx-13 tx-uppercase tx-bold tx-spacing-1">Cash Book Statistics</h6>
        <span class="d-block tx-12">{{ date("F  d, Y") }}</span>
      </div>
      <div class="btn-group" role="group">
        <a href="javascript:;" class="btn btn-secondary tx-12 active">Developed by:</a>
        <a href="https://utcworld.net" target="blank" class="btn btn-secondary tx-12">Universal Technology Corporation</a>
      </div>
    </div>
    <div class="card-body pd-0 bd-color-gray-lighter">
      <div class="row no-gutters tx-center">
        <div class="col-12 col-sm-4 pd-y-20 tx-left">
          <p class="pd-l-20 tx-12 lh-8 mg-b-0">Note: Your hand cash amount, bkash cash, bank cash show here....</p>
        </div>
        <div class="col-6 col-sm-2 pd-y-20">
          <h4 class="tx-inverse tx-lato tx-bold mg-b-5">$ {{ $handcash }}</h4>
          <p class="tx-11 mg-b-0 tx-uppercase">Hand Cash</p>
        </div>
        <div class="col-6 col-sm-2 pd-y-20 bd-l">
          <h4 class="tx-inverse tx-lato tx-bold mg-b-5">$ {{ $bankcash }}</h4>
          <p class="tx-11 mg-b-0 tx-uppercase">Bank Cash</p>
        </div>
        <div class="col-6 col-sm-2 pd-y-20 bd-l">
          <h4 class="tx-inverse tx-lato tx-bold mg-b-5">$ {{ $bkashcash }}</h4>
          <p class="tx-11 mg-b-0 tx-uppercase">Mobile Bank Cash</p>
        </div>
        <div class="col-6 col-sm-2 pd-y-20 bd-l">
          <h4 class="tx-inverse tx-lato tx-bold mg-b-5">$ {{ $total }}</h4>
          <p class="tx-11 mg-b-0 tx-uppercase" style="font-size: 20px;color: blue">Total Cash</p>
        </div>
      </div>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-12 col-sm-4 tx-left">
          <div id="piechart"></div>
        </div>
        <div class="col-sm-8">
          <div class="row">
            <div class="col-6 col-sm-2 pd-y-20 bd-l">
              <h4 class="tx-inverse tx-lato tx-bold">{{ $handcashasset }}</h4>
              <p class="tx-11 mg-b-0 tx-uppercase">Hand Cash Capital</p>
            </div>
            <div class="col-6 col-sm-2 pd-y-20 bd-l">
              <h4 class="tx-inverse tx-lato tx-bold mg-b-5">{{ $bankasset }}</h4>
              <p class="tx-11 mg-b-0 tx-uppercase">Bank Capital</p>
            </div>
            <div class="col-6 col-sm-2 pd-y-20 bd-l">
              <h4 class="tx-inverse tx-lato tx-bold mg-b-5">{{ $bkashasset }}</h4>
              <p class="tx-11 mg-b-0 tx-uppercase">Mobile Bank Capital</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
@push('script')
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
  google.charts.load('current', { 'packages': ['corechart'] });
  google.charts.setOnLoadCallback(drawChart);

  function drawChart() {
    var data = google.visualization.arrayToDataTable([
      ['Task', 'Hours per Day'],
      ['Hand Cash', {{ $handcash }}],
      ['Bank', {{ $bankcash }}],
      ['Bkash', {{ $bkashcash }}],
    ]);
    var options = { is3D: true };
    var chart = new google.visualization.PieChart(document.getElementById('piechart'));
    chart.draw(data, options);
  }
</script>
@endpush
