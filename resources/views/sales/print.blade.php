@extends('layouts.app')
@section('content')
<style>
@media print {
  body * { visibility: hidden; }
  #section-to-print, #section-to-print * { visibility: visible; }
  #section-to-print { position: absolute; left: 0; top: 0; }
}
.invoice { background: #fff; padding: 20px }
.invoice-company { font-size: 20px }
.invoice-header { margin: 0 -20px; background: #f0f3f4; padding: 20px }
.invoice-date, .invoice-from, .invoice-to { display: table-cell; width: 1% }
.invoice-from, .invoice-to { padding-right: 20px }
.invoice-date .date, .invoice-from strong, .invoice-to strong { font-size: 16px; font-weight: 600 }
.invoice-date { text-align: right; padding-left: 20px }
.invoice-price { display: table; width: 100% }
.invoice-price .invoice-price-left, .invoice-price .invoice-price-right { display: table-cell; padding: 20px; font-size: 20px; font-weight: 600; width: 75%; position: relative; vertical-align: middle }
.invoice-price .invoice-price-left .sub-price { display: table-cell; vertical-align: middle; padding: 0 20px }
.invoice-price small { font-size: 12px; font-weight: 400; display: block }
.invoice-price .invoice-price-row { display: table; float: left }
.invoice-price .invoice-price-right { width: 25%; background: #2d353c; color: #fff; font-size: 28px; text-align: right; vertical-align: bottom; font-weight: 300 }
.invoice-price .invoice-price-right small { display: block; opacity: .6; position: absolute; top: 10px; left: 10px; font-size: 12px }
.invoice-footer { border-top: 1px solid #ddd; padding-top: 10px; font-size: 10px }
.invoice-note { color: #999; margin-top: 80px; font-size: 85% }
.invoice>div:not(.invoice-footer) { margin-bottom: 20px }
.btn.btn-white, .btn.btn-white.disabled, .btn.btn-white.disabled:focus, .btn.btn-white.disabled:hover, .btn.btn-white[disabled], .btn.btn-white[disabled]:focus, .btn.btn-white[disabled]:hover { color: #2d353c; background: #fff; border-color: #d9dfe3; }
</style>

<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-print"></i> Sales Invoice</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Sales Print</span>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="invoice" id="section-to-print">
        <div class="invoice-company text-inverse">
          <span class="pull-right hidden-print"></span>
          <img src="{{ asset('assets/img/logo2.png') }}" style="height: 50px; width: 50px;" alt="" srcset="">
          RMC Chemical Co.Ltd
        </div>
        <div class="invoice-header">
          <div class="invoice-from">
            <small>from</small>
            <address class="m-b-5">
              <strong class="text-inverse">RMC, Co.</strong><br>
              1026, Anzir Manzil <br>
              Old GP Center Road,Jautola Cumilla<br>
              Phone: 01729-483000<br>
              Mobile: 01819-909044
            </address>
          </div>
          <div class="invoice-to">
            <small>to</small>
            <address class="m-b-5">
              <strong class="text-inverse">{{ $account->name }}</strong><br>
              {{ $account->shop }}<br>
              {{ $account->address }}<br>
              Phone: (088) {{ $account->phone }}<br>
            </address>
          </div>
          <div class="invoice-date">
            <small>Invoice / {{ date('M') }} period</small>
            <div class="date text-inverse m-t-5">{{ date('d,M,Y') }}</div>
            <div class="invoice-detail">
              #{{ $invoice }}<br>
              Services Product
            </div>
          </div>
        </div>
        <div class="invoice-content">
          <div class="table-responsive">
            <table class="table table-invoice table-bordered">
              <thead>
                <tr>
                  <th>SL.NO</th>
                  <th>DESCRIPTION OF ITEM</th>
                  <th class="text-center" width="10%">QUANTITY</th>
                  <th class="text-center" width="10%">TOTAL(LTR/KG)</th>
                  <th class="text-center" width="10%">Unit PRICE</th>
                  <th class="text-center" width="20%">SUB TOTAL</th>
                </tr>
              </thead>
              <tbody>
                @php $i = 1; @endphp
                @foreach ($pro as $row)
                  @php
                    $scale;
                    $sh = 0;
                    if ($row->kg) { $sh = $row->kg; $scale = $row->kg." kg"; }
                    else { $sh = $row->liter; $scale = $row->liter." Liter"; }
                  @endphp
                  <tr>
                    <td>{{ $i++ }}</td>
                    <td>
                      <span class="text-inverse">{{ $row->pro_name.'-'.$scale }}</span><br>
                    </td>
                    <td class="text-center">{{ $row->quantity }}</td>
                    <td class="text-center">{{ intval($row->quantity) * $sh }}</td>
                    <td class="text-center">{{ $row->price/$sh }}</td>
                    <td class="text-center">৳{{ $row->total }}</td>
                  </tr>
                @endforeach
                <tr>
                  <td class="text-right" colspan="5">SUBTOTAL</td>
                  <td class="text-center">৳ {{ $account->subtotal }}</td>
                </tr>
                <tr>
                  <td class="text-right" colspan="5">DISCOUNT</td>
                  <td class="text-center">৳ {{ $account->discount }}</td>
                </tr>
                <tr>
                  <td class="text-right" colspan="5">TOTAL(with old due)</td>
                  <td class="text-center">৳ {{ $account->total }}</td>
                </tr>
                <tr>
                  <td class="text-right" colspan="5">PAID</td>
                  <td class="text-center">৳ {{ $account->paid }}</td>
                </tr>
                <tr>
                  <td class="text-right" colspan="5">DUE</td>
                  <td class="text-center">৳ {{ $account->due }}</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="invoice-note">
            <div class="row">
              <div class="col-3">
                <hr>
                <p style="color:black;font-size:16px; font-weight: bold;" class="text-center">Received By</p>
              </div>
              <div class="col-3 ml-auto">
                <hr>
                <p style="color:black;font-size:16px; font-weight: bold;" class="text-center">From Rmc Office</p>
              </div>
            </div>
          </div>
          <div class="invoice-footer">
            <div class="row m-b-5 f-w-600">
              <div class="col-3 col-sm-3">
                <b style="color:black;font-size:16px;">Head Office:</b><br>
                Paramount Concord(3rd Floor)<br>
                9,9/1 &amp; 9/2 Hatkhola Road<br>
                Tikatuli,Wari,Dhaka.<br>
                Factory:Keranigonj,Dhaka
              </div>
              <div class="col-3 col-sm-3">
                <b style="color:black;font-size:16px;">Cumilla Office:</b><br>
                House-1026<br>
                Old GP Center Road<br>
                Jhawtala,Cumilla<br>
                Mob:01712-905949
              </div>
              <div class="col-3 col-sm-3">
                <img src="{{ asset('assets/img/frame.png') }}" style="height: 100px; width: 100px;" alt="" srcset="">
              </div>
              <div class="col-3 col-sm-3">
                <b style="color:black;font-size:16px;">Contact:</b><br>
                <span class="m-r-10"><i class="fa fa-fw fa-lg fa-facebook"></i>RMC comilla zone.</span>
                <br><span class="m-r-10"><i class="fa fa-fw fa-lg fa-phone"></i><b>HotLine:01729483000</b></span>
                <br><span class="m-r-10"><i class="fa fa-fw fa-lg fa-envelope"></i> rubelrmc00@gmail.com</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <a href="javascript:;" onclick="window.print()" class="btn btn-sm btn-danger m-b-10 p-l-5"><i class="fa fa-print t-plus-1 fa-fw fa-lg"></i> Print</a>
      <a href="{{ route('home') }}" class="btn btn-sm btn-light m-b-10 p-l-5"><i class="fa fa-arrow-left t-plus-1 fa-fw fa-lg"></i> Back</a>
    </div>
  </div>

</div>
@endsection
