@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-archive"></i> Stock Report</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Stock Report</span>
      </div>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-archive"></i> Stock Report</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="datatable1" class="table display responsive nowrap">
          <thead>
            <tr>
              <th>SL.No</th>
              <th>Product name</th>
              <th>Purchase Qty</th>
              <th>Sales Qty</th>
              <th>In Stock (Package)</th>
              <th>In stock (Ltr/Kg)</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            @php $i = 1; @endphp
            @foreach ($stock as $sl)
              @php
                $scale;
                $sh = 0;
                if ($sl->kg) { $sh = $sl->kg; $scale = $sl->kg." kg"; }
                else { $sh = $sl->liter; $scale = $sl->liter." Liter"; }
              @endphp
              <tr>
                <td class="text-center">{{ $i++ }}</td>
                <td>{{ $sl->pro_name.'-'.$scale }}</td>
                <td class="text-center">{{ $sl->puQuant }}</td>
                @if($sl->squant == "")
                  <td class="text-center">0</td>
                @else
                  <td class="text-center">{{ $sl->squant }}</td>
                @endif
                @php
                  $stock = 0;
                  if (!isset($sl->stock)) { $stock = $sl->puQuant - 0; }
                  else { $stock = $sl->stock; }
                @endphp
                <td class="text-center">{{ $stock }}</td>
                <td class="text-center">{{ $sh * $stock }}</td>
                @if($sl->puQuant > $sl->squant)
                  <td class="text-center"><span class="badge badge-primary">In stock</span></td>
                @else
                  <td class="text-center"><span class="badge badge-danger">Out of stock</span></td>
                @endif
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection
