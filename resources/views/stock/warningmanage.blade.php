@extends('layouts.app')
@section('content')
<script src="https://markcell.github.io/jquery-tabledit/assets/js/tabledit.min.js"></script>

<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-archive"></i> Warning Stock Manage</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Warning Stock Manage</span>
      </div>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h6 class="mb-0"><i class="fa fa-list"></i> Stock Warning Info</h6>
      <a href="{{ route('stockmanaging') }}" class="btn btn-primary btn-sm">Warning Stock Add</a>
    </div>
    <div class="card-body">
      <div class="form-layout">
        <div class="row clearfix">
          @csrf
          <div class="table-responsive">
            <table id="editable" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>Product ID</th>
                  <th>Product</th>
                  <th>Warning stock</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($data as $row)
                  <tr>
                    <td>{{ $row->id }}</td>
                    <td>{{ $row->pro_name }}</td>
                    <td>{{ $row->stock }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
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
  $.ajaxSetup({ headers: { 'X-CSRF-Token': $("input[name=_token]").val() } });
  $('#editable').Tabledit({
    url: '{{ route("tabledit.action") }}',
    dataType: "json",
    columns: {
      identifier: [0, 'id'],
      editable: [[2, 'stock']]
    },
    restoreButton: false,
    onSuccess: function(data, textStatus, jqXHR) {
      if (data.action == 'delete') { $('#' + data.id).remove(); }
    }
  });
});
</script>
@endpush
