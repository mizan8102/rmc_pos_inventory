@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-bar-chart"></i> Employee Report</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Employee Report</span>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-bar-chart"></i> Employee Report</h6>
    </div>
    <div class="card-body">
      <p>No report data available.</p>
    </div>
  </div>

</div>
@endsection
