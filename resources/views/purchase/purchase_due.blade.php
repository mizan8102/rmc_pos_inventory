@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-shopping-bag"></i> Purchase Due</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Purchase Due</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-plus-circle"></i> Purchase Due Paid</h6>
    </div>
    <div class="card-body">
      <form action="{{ url('/add_supplier_due') }}" method="post">
        @csrf
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-3">
              <select class="select2-show-search form-control" name="sup_id" id="sup_id" required data-placeholder="Choose suppliers">
                <option label="Choose one">Choose supplier</option>
                @foreach ($supp as $row)
                  <option value="{{ $row->id }}">{{ $row->sup_name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-lg-3">
              <input class="form-control" type="text" readonly required name="bill_no" id="" value="{{ $invoice }}">
            </div>
            <div class="col-lg-3">
              <input type="text" name="olddue" id="olddue" class="form-control" readonly placeholder="Old due">
            </div>
            <div class="col-lg-3">
              <input type="text" name="date" id="tbDate" autocomplete="off" readonly required class="form-control" value="{{ date("d-m-Y") }}" placeholder="date">
            </div>
          </div><!-- row -->

          <div class="row mg-b-25">
            <div class="col-lg-3">
              <label class="form-control-label">Paid: <span class="tx-danger">*</span></label>
              <input type="text" name="paid" id="paid" required class="form-control" placeholder="Paid" onkeyup="showdue()">
            </div>
            <div class="col-lg-3">
              <label class="form-control-label">Due: <span class="tx-danger">*</span></label>
              <input type="text" name="due" required value="0" readonly class="form-control" placeholder="Due" id="due">
            </div>
            <div class="col-lg-3">
              <label class="form-control-label">Choose payment method: <span class="tx-danger">*</span></label>
              <select name="payment" id="payment" class="form-control">
                <option value="cash">Cash</option>
                <option value="bank">Bank</option>
                <option value="bkash">Mobile Bank</option>
              </select>
            </div>
            <div class="col-lg-3">
              <label class="form-control-label">Mobile/Bank Type <span class="tx-danger" id="bng">*</span></label>
              <input class="form-control" type="hidden" name="bacc" id="bacc">
              <select class="form-control select2-show-search" name="acc" id="acc" data-placeholder="Choose one..">
                <option value="">choose one..</option>
              </select>
              <input type="text" id="transno" name="cheque" class="form-control" placeholder="cheque no/reff id">
            </div>
          </div><!-- row -->
          <div class="form-layout-footer">
            <button class="btn btn-primary mg-r-5" type="submit">Submit</button>
          </div><!-- form-layout-footer -->
        </div><!-- form-layout -->
      </form>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-list"></i> Purchase Due</h6>
    </div>
    <div class="card-body">
      @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
      <div class="table-responsive">
        <table class="table table-bordered table-primary">
          <thead>
            <tr>
              <th>Date</th>
              <th>Bill</th>
              <th>Supplier</th>
              <th>Status</th>
              <th>Paid</th>
              <th>Due</th>
            </tr>
          </thead>
          <tbody id="datahel"></tbody>
          <tfoot id="tfoothel"></tfoot>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection
@push('script')
<script>
function viewpurchase(id) {}

$('input[id$=tbDate]').datepicker({ dateFormat: 'dd-mm-yy' });

function fetchData(id) {
  var mm = id;
  var url = '{{ url('duepurch') }}';
  $.ajax({
    type: "GET",
    url: url,
    data: { id: mm },
    dataType: "json",
    success: function(response) {
      var sum = 0;
      document.getElementById('olddue').value = 0;
      $("#datahel").html(" ");
      $('#tfoothel').html(" ");
      $.each(response.pur, function(key, item) {
        $('#datahel').append('<tr><td>' + item.date + '</td><td>' + item.voucher_id + '</td><td>' + item.sup_name + '</td><td>' + item.status + '</td><td>' + item.paid + '</td><td>৳ ' + item.due + '</td> </tr>');
      });
      document.getElementById('olddue').value = response.last.due;
      $('#tfoothel').append('<tr class="text-offset"> <td colspan="5">Total Due</td><td>৳  ' + response.last.due + '.00</td></tr>');
    }
  });
}

$("#acc").prop("disabled", true);

$(function() {
  'use strict';
  $('.select2').select2({ minimumResultsForSearch: Infinity });
  $('.select2-show-search').select2({ minimumResultsForSearch: '' });
  $('.select2-tag').select2({ tags: true, tokenSeparators: [',', ' '] });
});

$('#sup_id').on('change', function() {
  var res = this.value;
  fetchData(res);
});

$("#transno").hide();
$('#payment').on('change', function() {
  var res = this.value;
  if (res == 'cash') {
    $("#transno").hide();
    $('#acc').html(" ");
    $("#acc").append('<option label="choose one..">Choose one..</option>');
    $("#acc").prop("disabled", true);
  }
  if (res == 'bkash') {
    $("#acc").prop("disabled", false);
    $('#acc').html(" ");
    $("#transno").show();
    $("#acc").append('<option label="choose one..">Choose one..</option>');
    @foreach ($mobile as $rr)
      $("#acc").append('<option value="{{ $rr->id }}">{{ $rr->ac_name."  __ A/C -".$rr->number }}</option>');
    @endforeach
  }
  if (res == 'bank') {
    $("#acc").prop("disabled", false);
    $('#acc').html(" ");
    $("#transno").show();
    $("#acc").append('<option label="choose one..">Choose one..</option>');
    @foreach ($bank as $rr)
      $("#acc").append('<option value="{{ $rr->id }}">{{ $rr->bank_name."  __ A/C -".$rr->ac_number }}</option>');
    @endforeach
  }
});

function showdue() {
  document.getElementById('due').value = document.getElementById('olddue').value - document.getElementById('paid').value;
}
</script>
@endpush
