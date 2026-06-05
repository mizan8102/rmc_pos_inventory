@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-bullseye"></i> Employee Sales Target</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Add Sales Target</span>
      </div>
    </div>
    <a href="{{ route('targetreport') }}" class="btn btn-outline-primary btn-sm">
      <i class="fa fa-list"></i> View Targets
    </a>
  </div>

  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-plus-circle"></i> Assign Sales Target</h6>
    </div>
    <div class="card-body">
      <form action="{{ url('inserttarget') }}" method="post">
        @csrf

        <div class="row g-3 mb-3">
          <div class="col-lg-6">
            <label class="form-control-label">Employee Name <span class="tx-danger">*</span></label>
            <select name="emp_id" class="form-control select2-show-search" data-placeholder="Choose employee">
              <option value="">Choose employee</option>
              @foreach ($employee as $row)
                <option value="{{ $row->id }}">{{ $row->name }} — {{ $row->phone }}</option>
              @endforeach
            </select>
            @error('name')
              <div class="alert alert-danger mt-2 py-2">
                <button type="button" class="btn-close float-end" data-bs-dismiss="alert"></button>
                {{ $message }}
              </div>
            @enderror
          </div>
        </div>

        <div class="table-responsive mb-3">
          <table class="table table-bordered" id="tab_logic">
            <thead>
              <tr>
                <th style="width:60px">#</th>
                <th>Product</th>
                <th>Target Qty</th>
              </tr>
            </thead>
            <tbody>
              <tr id="addr0">
                <td>1</td>
                <td>
                  <select class="select2-show-search form-control" name="pro_id[]" required data-placeholder="Choose product" style="min-width:200px">
                    <option value="">Choose product</option>
                    @foreach ($product as $row)
                      <option value="{{ $row->id }}">{{ $row->pro_name }}</option>
                    @endforeach
                  </select>
                </td>
                <td>
                  <input type="number" name="qty[]" placeholder="Enter qty" class="form-control" style="max-width:160px" min="0">
                </td>
              </tr>
              <tr id="addr1"></tr>
            </tbody>
          </table>
        </div>

        <div class="d-flex gap-2 mb-3">
          <a href="javascript:;" id="add_row" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Add Row
          </a>
          <a href="javascript:;" id="delete_row" class="btn btn-danger btn-sm">
            <i class="fa fa-minus"></i> Delete Row
          </a>
        </div>

        <div class="form-layout-footer">
          <button class="btn btn-primary" type="submit">
            <i class="fa fa-save"></i> Save Target
          </button>
        </div>
      </form>
    </div>
  </div>

</div>
@endsection

@push('script')
<script>
$(function () {
  function initSelect2() {
    $('.select2-show-search').select2({ minimumResultsForSearch: '' });
  }
  initSelect2();

  var i = 1;
  $("#add_row").click(function () {
    var b = i - 1;
    $('.select2-show-search').select2("destroy");
    $('#addr' + i).html($('#addr' + b).html()).find('td:first-child').html(i + 1);
    $('#tab_logic tbody').append('<tr id="addr' + (i + 1) + '"></tr>');
    i++;
    initSelect2();
  });

  $("#delete_row").click(function () {
    if (i > 1) { $("#addr" + (i - 1)).html(''); i--; }
  });
});
</script>
@endpush
