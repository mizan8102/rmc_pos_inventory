@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

@php
  use Carbon\Carbon;
  $now   = Carbon::now();
  $today = date('Y-m-d');

  $ttsales = DB::table('account_sales')->where('date',$today)->sum('total');
  $psales  = DB::table('account_sales')->where('date',$today)->sum('paid');
  $dsales  = DB::table('account_sales')->where('date',$today)->sum('due');

  $wtotal  = DB::table('account_sales')->whereBetween('date',[Carbon::now()->startOfWeek(),Carbon::now()->endOfWeek()])->whereMonth('date',$now->month)->whereYear('date',$now->year)->sum('total');
  $wpaid   = DB::table('account_sales')->whereBetween('date',[Carbon::now()->startOfWeek(),Carbon::now()->endOfWeek()])->whereMonth('date',$now->month)->whereYear('date',$now->year)->sum('paid');
  $wdue    = DB::table('account_sales')->whereBetween('date',[Carbon::now()->startOfWeek(),Carbon::now()->endOfWeek()])->whereMonth('date',$now->month)->whereYear('date',$now->year)->sum('due');

  $mtotal  = DB::table('account_sales')->whereMonth('date',$now->month)->whereYear('date',$now->year)->sum('total');
  $mpaid   = DB::table('account_sales')->whereMonth('date',$now->month)->whereYear('date',$now->year)->sum('paid');
  $mdue    = DB::table('account_sales')->whereMonth('date',$now->month)->whereYear('date',$now->year)->sum('due');

  $ytotal  = DB::table('account_sales')->sum('total');
  $ypaid   = DB::table('account_sales')->sum('paid');
  $ydue    = DB::table('account_sales')->sum('due');

  $ccount  = DB::table('customers')->count();
  $scount  = DB::table('suppliers')->count();
  $ecount  = DB::table('employees')->count();
  $rcount  = DB::table('refferences')->count();
@endphp

{{-- ── Page Header ── --}}
<div class="rmc-page-header">
  <div>
    <h4 class="rmc-page-title"><i class="fa fa-tachometer"></i> Dashboard</h4>
    <div class="rmc-breadcrumb">
      <a href="{{ route('home') }}">Home</a>
      <span class="sep">/</span>
      <span class="active">Dashboard</span>
    </div>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('product.sales') }}" class="btn btn-primary btn-sm">
      <i class="fa fa-plus-circle"></i> New Sale
    </a>
    @if(Auth::user()->role_id == 1)
    <a href="{{ route('purchase.add') }}" class="btn btn-outline-primary btn-sm">
      <i class="fa fa-shopping-bag"></i> New Purchase
    </a>
    @endif
  </div>
</div>

{{-- ── Sales Summary Cards ── --}}
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card" style="background:linear-gradient(135deg,#2563eb,#1d4ed8)">
      <div class="d-flex align-items-start justify-content-between mb-2">
        <div class="stat-label mb-1">Today's Sales</div>
        <div class="stat-icon"><i class="fa fa-sun-o"></i></div>
      </div>
      <div class="stat-value">৳<span class="ctr" data-val="{{ $ttsales }}">0</span></div>
      <hr class="stat-divider">
      <div class="d-flex gap-4">
        <div><div class="stat-sub">Paid</div><div style="font-weight:700;font-size:.9rem">৳<span class="ctr" data-val="{{ $psales }}">0</span></div></div>
        <div><div class="stat-sub">Due</div><div style="font-weight:700;font-size:.9rem">৳<span class="ctr" data-val="{{ $dsales }}">0</span></div></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card" style="background:linear-gradient(135deg,#06b6d4,#0e7490)">
      <div class="d-flex align-items-start justify-content-between mb-2">
        <div class="stat-label mb-1">This Week</div>
        <div class="stat-icon"><i class="fa fa-calendar-o"></i></div>
      </div>
      <div class="stat-value">৳<span class="ctr" data-val="{{ $wtotal }}">0</span></div>
      <hr class="stat-divider">
      <div class="d-flex gap-4">
        <div><div class="stat-sub">Paid</div><div style="font-weight:700;font-size:.9rem">৳<span class="ctr" data-val="{{ $wpaid }}">0</span></div></div>
        <div><div class="stat-sub">Due</div><div style="font-weight:700;font-size:.9rem">৳<span class="ctr" data-val="{{ $wdue }}">0</span></div></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card" style="background:linear-gradient(135deg,#7c3aed,#5b21b6)">
      <div class="d-flex align-items-start justify-content-between mb-2">
        <div class="stat-label mb-1">This Month</div>
        <div class="stat-icon"><i class="fa fa-calendar"></i></div>
      </div>
      <div class="stat-value">৳<span class="ctr" data-val="{{ $mtotal }}">0</span></div>
      <hr class="stat-divider">
      <div class="d-flex gap-4">
        <div><div class="stat-sub">Paid</div><div style="font-weight:700;font-size:.9rem">৳<span class="ctr" data-val="{{ $mpaid }}">0</span></div></div>
        <div><div class="stat-sub">Due</div><div style="font-weight:700;font-size:.9rem">৳<span class="ctr" data-val="{{ $mdue }}">0</span></div></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="stat-card" style="background:linear-gradient(135deg,#1e2d40,#2d3f57)">
      <div class="d-flex align-items-start justify-content-between mb-2">
        <div class="stat-label mb-1">All Time Sales</div>
        <div class="stat-icon"><i class="fa fa-line-chart"></i></div>
      </div>
      <div class="stat-value">৳<span class="ctr" data-val="{{ $ytotal }}">0</span></div>
      <hr class="stat-divider">
      <div class="d-flex gap-4">
        <div><div class="stat-sub">Paid</div><div style="font-weight:700;font-size:.9rem">৳<span class="ctr" data-val="{{ $ypaid }}">0</span></div></div>
        <div><div class="stat-sub">Due</div><div style="font-weight:700;font-size:.9rem">৳<span class="ctr" data-val="{{ $ydue }}">0</span></div></div>
      </div>
    </div>
  </div>
</div>

{{-- ── Chart + Quick Actions ── --}}
<div class="row g-3 mb-4">
  <div class="col-xl-8">
    <div class="card h-100" style="margin-bottom:0">
      <div class="card-header">
        <h6><i class="fa fa-area-chart"></i> Sales vs Purchase — Daily</h6>
        <span class="badge" style="background:#f1f5f9;color:#64748b;font-size:.72rem">{{ $now->format('F Y') }}</span>
      </div>
      <div class="card-body">
        <div id="chartContainer" style="height:280px"></div>
      </div>
    </div>
  </div>
  <div class="col-xl-4">
    <div class="card h-100" style="margin-bottom:0">
      <div class="card-header">
        <h6><i class="fa fa-bolt"></i> Quick Actions</h6>
      </div>
      <div class="card-body d-flex flex-column gap-2">
        <a href="{{ route('product.sales') }}" class="btn btn-primary w-100 justify-content-start">
          <i class="fa fa-shopping-cart"></i> Create POS Sale
        </a>
        @if(Auth::user()->role_id == 1)
        <a href="{{ route('purchase.add') }}" class="btn btn-outline-primary w-100 justify-content-start">
          <i class="fa fa-shopping-bag"></i> New Purchase
        </a>
        <a href="{{ route('sales.report') }}" class="btn btn-outline-success w-100 justify-content-start">
          <i class="fa fa-bar-chart"></i> Sales Report
        </a>
        <a href="{{ route('purchase.report') }}" class="btn btn-outline-secondary w-100 justify-content-start">
          <i class="fa fa-bar-chart"></i> Purchase Report
        </a>
        <a href="{{ route('incomesheet') }}" class="btn btn-outline-info w-100 justify-content-start">
          <i class="fa fa-file-text-o"></i> Income Sheet
        </a>
        <a href="{{ route('balancesheet') }}" class="btn btn-outline-dark w-100 justify-content-start">
          <i class="fa fa-balance-scale"></i> Balance Sheet
        </a>
        @endif
        <a href="{{ route('customer') }}" class="btn btn-outline-secondary w-100 justify-content-start">
          <i class="fa fa-users"></i> Customers
        </a>
      </div>
    </div>
  </div>
</div>

{{-- ── Counter Cards ── --}}
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <a href="{{ route('customer') }}" class="counter-card">
      <div class="counter-icon" style="background:#dbeafe;color:#2563eb">
        <i class="fa fa-users fa-lg"></i>
      </div>
      <div>
        <div class="counter-val ctr" data-val="{{ $ccount }}">0</div>
        <div class="counter-label">Total Customers</div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-xl-3">
    @if(Auth::user()->role_id == 1)
    <a href="{{ route('supplierinfo') }}" class="counter-card">
    @else
    <div class="counter-card">
    @endif
      <div class="counter-icon" style="background:#d1fae5;color:#10b981">
        <i class="fa fa-truck fa-lg"></i>
      </div>
      <div>
        <div class="counter-val ctr" data-val="{{ $scount }}">0</div>
        <div class="counter-label">Total Suppliers</div>
      </div>
    @if(Auth::user()->role_id == 1)
    </a>
    @else
    </div>
    @endif
  </div>
  <div class="col-sm-6 col-xl-3">
    <a href="{{ route('employee_salary') }}" class="counter-card">
      <div class="counter-icon" style="background:#ede9fe;color:#7c3aed">
        <i class="fa fa-user-tie fa-lg"></i>
      </div>
      <div>
        <div class="counter-val ctr" data-val="{{ $ecount }}">0</div>
        <div class="counter-label">Total Employees</div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-xl-3">
    <a href="{{ route('comission') }}" class="counter-card">
      <div class="counter-icon" style="background:#fef3c7;color:#f59e0b">
        <i class="fa fa-handshake-o fa-lg"></i>
      </div>
      <div>
        <div class="counter-val ctr" data-val="{{ $rcount }}">0</div>
        <div class="counter-label">References</div>
      </div>
    </a>
  </div>
</div>

{{-- ── Sales Due Alert ── --}}
@php $totalDue = DB::table('account_sales')->sum('due'); @endphp
@if($totalDue > 0)
<div class="alert alert-warning d-flex align-items-center gap-2 mb-3" style="font-size:.84rem">
  <i class="fa fa-exclamation-triangle fa-lg"></i>
  <div>Total outstanding customer due: <strong>৳{{ number_format($totalDue, 2) }}</strong></div>
  <a href="{{ route('sales.due') }}" class="btn btn-warning btn-sm ms-auto">View Dues</a>
</div>
@endif

</div>
@endsection

@push('script')
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<script>
$(function () {
  // Animated counters
  $('.ctr[data-val]').each(function () {
    var $el = $(this);
    var target = parseFloat($el.data('val')) || 0;
    $({ n: 0 }).animate({ n: target }, {
      duration: 1500, easing: 'swing',
      step: function () { $el.text(Math.ceil(this.n).toLocaleString()); },
      complete: function () { $el.text(target.toLocaleString()); }
    });
  });
});

window.onload = function () {
  var chart = new CanvasJS.Chart('chartContainer', {
    animationEnabled: true,
    theme: 'light2',
    title: { text: '' },
    axisX: {
      crosshair: { enabled: true, snapToDataPoint: true },
      labelFontSize: 11, labelFontColor: '#94a3b8',
      gridColor: '#f1f5f9', tickColor: 'transparent',
    },
    axisY: {
      title: 'Amount (৳)',
      titleFontSize: 11, titleFontColor: '#94a3b8',
      labelFontSize: 11, labelFontColor: '#94a3b8',
      gridColor: '#f1f5f9', tickColor: 'transparent',
      crosshair: { enabled: true }
    },
    toolTip: { shared: true, borderRadius: 6 },
    legend: {
      cursor: 'pointer', verticalAlign: 'top', horizontalAlign: 'right',
      dockInsidePlotArea: false, fontSize: 12,
      itemclick: function (e) {
        e.dataSeries.visible = (typeof e.dataSeries.visible === 'undefined' || e.dataSeries.visible) ? false : true;
        chart.render();
      }
    },
    data: [
      {
        type: 'splineArea',
        showInLegend: true, name: 'Total Sales',
        yValueFormatString: '৳#,##0',
        markerType: 'circle', markerSize: 5,
        color: '#2563eb', fillOpacity: .1,
        dataPoints: <?php echo json_encode($data, JSON_NUMERIC_CHECK); ?>
      },
      {
        type: 'splineArea',
        showInLegend: true, name: 'Total Purchase',
        yValueFormatString: '৳#,##0',
        markerType: 'circle', markerSize: 5,
        color: '#10b981', fillOpacity: .1,
        dataPoints: <?php echo json_encode($pu, JSON_NUMERIC_CHECK); ?>
      }
    ]
  });
  chart.render();
};
</script>
@endpush
