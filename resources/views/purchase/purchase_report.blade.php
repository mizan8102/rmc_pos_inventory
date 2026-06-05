@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-bar-chart"></i> Purchase Report</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Purchase Report</span>
      </div>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-bar-chart"></i> Purchase Report</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="datatable1" class="table display responsive nowrap">
          <thead>
            <tr>
              <th>SL.No</th>
              <th>Product name</th>
              <th>Category</th>
              <th>Total qty</th>
              <th>Total(ltr/kg)</th>
              <th>Purchase amount</th>
            </tr>
          </thead>
          <tbody>
            @php $i = 1; @endphp
            @foreach ($pure as $sl)
              @php
                $scale;
                $sh = 0;
                if ($sl->kg) {
                  $sh = $sl->kg;
                  $scale = $sl->kg." kg";
                } else {
                  $sh = $sl->liter;
                  $scale = $sl->liter." Liter";
                }
              @endphp
              <tr>
                <td>{{ $i++ }}</td>
                <td>{{ $sl->pro_name.'-'.$scale }}</td>
                <td>{{ $sl->cat_name }}</td>
                <td>{{ $sl->puQuant }}</td>
                <td class="text-center">{{ $sh * $sl->puQuant }}</td>
                <td>{{ $sl->puPrice }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection
