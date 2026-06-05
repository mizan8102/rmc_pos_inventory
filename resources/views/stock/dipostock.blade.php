@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-archive"></i> Dipo Stock</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Dipo Stock</span>
      </div>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-archive"></i> Dipo Stock <small class="text-muted">(dipo wise product stock)</small></h6>
    </div>
    <div class="card-body">
      @php
        use Carbon\Carbon;
        $date = Carbon::now();
        $cuDate = $date->format('F');
      @endphp
      <div class="table-responsive">
        <table class="table table-bordered" id="datatable1">
          <thead class="bg-danger">
            <tr>
              <th>
                <label class="ckbox mg-b-0">
                  <input type="checkbox"><span></span>
                </label>
              </th>
              <th>Dipo</th>
              <th>Product</th>
              <th>Purchase Qty</th>
              <th>Sales Qty</th>
              <th>Stock</th>
              <th>Stock (Ltr/KG)</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($dipo as $row)
              @php
                $scale;
                $sh = 0;
                if ($row->kg) { $sh = $row->kg; $scale = $row->kg." kg"; }
                else { $sh = $row->liter; $scale = $row->liter." Liter"; }
              @endphp
              <tr>
                <td>
                  <label class="ckbox mg-b-0">
                    <input type="checkbox" checked><span></span>
                  </label>
                </td>
                <td>{{ $row->dipo_name }}</td>
                <td>{{ $row->pro_name.'-'.$scale }}</td>
                <td>{{ $row->pQuant }}</td>
                @if($row->sQuant == null)
                  <td>0</td>
                @else
                  <td>{{ $row->sQuant }}</td>
                @endif
                @php
                  $stock = 0;
                  if (!isset($row->stock)) { $stock = $row->pQuant - 0; }
                  else { $stock = $row->stock; }
                @endphp
                <td>{{ $stock }}</td>
                <td>{{ $sh * $stock }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection

@push('script')
@endpush
