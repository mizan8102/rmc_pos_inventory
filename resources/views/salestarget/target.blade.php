@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-bullseye"></i> Sales Target Report</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Target Report</span>
      </div>
    </div>
    <a href="{{ route('addtarget') }}" class="btn btn-primary btn-sm">
      <i class="fa fa-plus-circle"></i> Add Target
    </a>
  </div>

  <div class="card">
    <div class="card-header">
      @php use Carbon\Carbon; $cuDate = Carbon::now()->format('F Y'); @endphp
      <h6><i class="fa fa-list-alt"></i> {{ $cuDate }} — Employee Sales Targets</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered" id="datatable1">
          <thead>
            <tr>
              <th><input type="checkbox"></th>
              <th>Employee Name</th>
              <th>Product</th>
              <th>Target Qty</th>
              <th>Sales Qty</th>
              <th>Remaining</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($ss as $row)
              @php
                $sQty = intval($row->sQuant);
                $tQty = intval($row->tQuant);
                $remaining = $tQty - $sQty;
                $pct = $tQty > 0 ? round(($sQty / $tQty) * 100) : 0;
              @endphp
              <tr>
                <td><input type="checkbox"></td>
                <td><strong>{{ $row->name }}</strong></td>
                <td>{{ $row->pro_name }}</td>
                <td>{{ $tQty }}</td>
                <td>{{ $sQty }}</td>
                <td>
                  @if($remaining > 0)
                    <span class="badge bg-warning">{{ $remaining }} left</span>
                  @else
                    <span class="badge bg-success">Completed</span>
                  @endif
                </td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="progress flex-grow-1" style="height:7px;border-radius:4px">
                      <div class="progress-bar {{ $pct >= 100 ? 'bg-success' : 'bg-primary' }}"
                           style="width:{{ min($pct,100) }}%"></div>
                    </div>
                    <small class="text-muted" style="white-space:nowrap;font-size:.72rem">{{ $pct }}%</small>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection
