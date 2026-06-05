@extends('layouts.app')
@section('content')
<style>
.table, .table tr, .table td { background-color: white !important; }
</style>

<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-archive"></i> Stock Warning Setup</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Stock Warning Information</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h6 class="mb-0"><i class="fa fa-plus-circle"></i> Stock Warning Info Add</h6>
      <a href="{{ route('managewarning') }}" class="btn btn-primary btn-sm">Manage Warning Stock</a>
    </div>
    <div class="card-body">
      <form action="{{ url('insertwarningstock') }}" method="post">
        @csrf
        <div class="form-layout">
          <div class="row clearfix">
            <div class="table-responsive">
              <table class="table table-bordered" id="tab_logic">
                <thead>
                  <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Product</th>
                    <th class="text-center">Warning Qty</th>
                  </tr>
                </thead>
                <tbody>
                  <tr id='addr0'>
                    <td class="text-center">1</td>
                    <td class="text-center">
                      <select class="select2-show-search form-control" style="width: 240px;" required name="pro_id[]" id="pro_id" data-placeholder="Choose products">
                        <option label="Choose one">Choose product..</option>
                        @foreach ($product as $row)
                          <option value="{{ $row->id }}">{{ $row->pro_name }}</option>
                        @endforeach
                      </select>
                    </td>
                    <td class="text-center"><input type="number" name='qty[]' required placeholder='Enter Qty' class="form-control wd-200" step="0" min="0"/></td>
                  </tr>
                  <tr id='addr1'></tr>
                </tbody>
              </table>
            </div>
          </div>
          <div class="row clearfix">
            <div class="col-md-12">
              <a href="javascript:;" id="add_row" class="btn btn-primary pull-left">Add Row</a>
              <a href="javascript:;" id='delete_row' class="pull-right btn btn-danger">Delete Row</a>
            </div>
          </div>
        </div><!-- form-layout --><br>
        <div class="form-layout-footer">
          <button class="btn btn-info mg-r-5" type="submit">Save</button>
        </div><!-- form-layout-footer -->
      </form>
    </div>
  </div>

</div>
@endsection

@push('script')
<script>
$(function() {
  'use strict';
  $('.select2').select2({ minimumResultsForSearch: Infinity });
  $('.select2-show-search').select2({ minimumResultsForSearch: '' });
  $('.select2-tag').select2({ tags: true, tokenSeparators: [',', ' '] });
});

$(document).ready(function() {
  var i = 1;
  $("#add_row").click(function() {
    b = i - 1;
    $('.select2-show-search').select2("destroy");
    $('#addr' + i).html($('#addr' + b).html()).find('td:first-child').html(i + 1);
    $('#tab_logic').append('<tr id="addr' + (i + 1) + '"></tr>');
    i++;
    'use strict';
    $('.select2').select2({ minimumResultsForSearch: Infinity });
    $('.select2-show-search').select2({ minimumResultsForSearch: '' });
    $('.select2-tag').select2({ tags: true, tokenSeparators: [',', ' '] });
  });
  $("#delete_row").click(function() {
    if (i > 1) { $("#addr" + (i - 1)).html(''); i--; }
    calc();
  });
});
</script>
@endpush
