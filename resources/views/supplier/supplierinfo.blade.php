@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-truck"></i> Supplier</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Supplier Information</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4" id="myDIV">
    <div class="card-header">
      <h6><i class="fa fa-plus-circle"></i> Add Supplier Information</h6>
    </div>
    <div class="card-body">
      <form action="{{ url('/add_supplier') }}" method="post">
        @csrf
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-3">
              <input type="text" name="com_name" id="position" class="form-control" placeholder="Company name">
            </div>
            <div class="col-lg-3">
              <input class="form-control" type="number" required name="phone" id="phone" placeholder="Mobile number">
            </div>
            <div class="col-lg-3">
              <input type="text" name="address" class="form-control" placeholder="Address">
            </div>
            <div class="col-lg-3">
              <input class="form-control" type="text" name="details" required placeholder="Enter details">
            </div>
          </div><!-- row -->
          <div class="form-layout-footer">
            <button class="btn btn-primary mg-r-5">Submit</button>
          </div><!-- form-layout-footer -->
        </div><!-- form-layout -->
      </form>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h6 class="mb-0"><i class="fa fa-list"></i> Supplier Information</h6>
      <div class="btn-group" role="group">
        <button type="button" id="button" class="btn btn-info btn-sm" onclick="printDiv()"><i class="fa fa-print"></i> Print</button>
        <button type="button" class="btn btn-primary btn-sm" onclick="myFunction()"><i class="fa fa-send"></i> Supplier Add</button>
      </div>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="datatable1" class="table display responsive nowrap">
          <thead>
            <tr>
              <th>Company Name</th>
              <th>Address</th>
              <th>Phone</th>
              <th>Details</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($supplier as $sl)
              <tr>
                <td>{{ $sl->sup_name }}</td>
                <td>{{ $sl->address }}</td>
                <td>{{ $sl->phone }}</td>
                <td>{{ $sl->details }}</td>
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
<script>
var x = document.getElementById("myDIV");
x.style.display = "none";

function myFunction() {
  if (x.style.display === "none") { x.style.display = "block"; } else { x.style.display = "none"; }
}

$(function() {
  'use strict';
  $('.select2').select2({ minimumResultsForSearch: Infinity });
  $('.select2-show-search').select2({ minimumResultsForSearch: '' });
  $('.select2-tag').select2({ tags: true, tokenSeparators: [',', ' '] });
  $('.fc-datepicker').datepicker({ showOtherMonths: true, selectOtherMonths: true });
});
</script>
@endpush
