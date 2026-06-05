@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-exchange"></i> Amount Exchange</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Taka Exchange</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-exchange"></i> Amount Exchange <small class="text-muted">(cash-bank/bank-cash/mobile-cash/mobile-bank)</small></h6>
    </div>
    <div class="card-body">
      <form id="contactform">
        <div class="row">
          <div class="col-md-6">
            <div class="card">
              <div class="card-header bg-secondary">
                <h6 class="mb-0 text-white">From</h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label class="form-control-label">From: <span class="tx-danger">*</span></label>
                      <select name="payment" class="form-control" required id="payment">
                        <option value="cash">Cash</option>
                        <option value="bank">Bank</option>
                        <option value="bkash">Mobile Banking</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label class="form-control-label">Account: <span class="tx-danger">*</span></label>
                      <input class="form-control" type="hidden" name="bacc" id="bacc">
                      <select class="form-control" name="acc" id="acc" data-placeholder="Choose one..">
                        <option value="">choose one..</option>
                      </select>
                    </div>
                  </div>
                </div><!-- row -->
                <div class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label class="form-control-label">Amount: <span class="tx-danger">*</span></label>
                      <input class="form-control" id="amount" required type="text" name="amount" placeholder="amount">
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label class="form-control-label">Date: <span class="tx-danger">*</span></label>
                      <input class="form-control" id="tbDate" value="{{ date("d-m-Y") }}" type="text" name="date" required>
                    </div>
                  </div>
                </div><!-- row -->
              </div><!-- card-body -->
            </div><!-- card -->
          </div>

          <div class="col-md-6 mg-t-30 mg-md-t-0">
            <div class="card">
              <div class="card-header bg-info">
                <h6 class="mb-0 tx-white tx-normal">To</h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label class="form-control-label">To: <span class="tx-danger">*</span></label>
                      <select name="payment" class="form-control" required id="to">
                        <option value="cash">Cash</option>
                        <option value="bank">Bank</option>
                        <option value="bkash">Mobile Banking</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="form-group">
                      <label class="form-control-label">Account: <span class="tx-danger">*</span></label>
                      <input class="form-control" type="hidden" name="tobacc" id="tobacc">
                      <select class="form-control" name="toacc" id="toacc" data-placeholder="Choose one..">
                        <option value="">choose one..</option>
                      </select>
                    </div>
                  </div>
                </div><!-- row -->
                <div class="row">
                  <div class="col-lg-6">
                    <div class="form-group">
                      <button class="btn btn-info mt-4" type="submit">Save</button>
                      <button type="reset" class="btn btn-secondary mt-4">Reset</button>
                    </div>
                  </div>
                </div>
              </div><!-- card-body -->
            </div><!-- card -->
          </div>
        </div><!-- row -->
      </form>
    </div>
  </div>

</div>
@endsection

@push('script')
<script>
$('input[id$=tbDate]').datepicker({ dateFormat: 'dd-mm-yy' });
$("#acc").prop("disabled", true);
$("#toacc").prop("disabled", true);

$('#payment').on('change', function() {
  var res = this.value;
  if (res == 'cash') {
    $('#acc').html(" ");
    $("#acc").append('<option label="choose one..">Choose one..</option>');
    $("#acc").prop("disabled", true);
  }
  if (res == 'bkash') {
    $("#acc").prop("disabled", false);
    $('#acc').html(" ");
    $("#acc").append('<option label="choose one..">Choose one..</option>');
    @foreach ($mobile as $rr)
      $("#acc").append('<option value="{{ $rr->id }}">{{ $rr->ac_name."  __ A/C -".$rr->number }}</option>');
    @endforeach
  }
  if (res == 'bank') {
    $("#acc").prop("disabled", false);
    $('#acc').html(" ");
    $("#acc").append('<option label="choose one..">Choose one..</option>');
    @foreach ($bank as $rr)
      $("#acc").append('<option value="{{ $rr->id }}">{{ $rr->bank_name."  __ A/C -".$rr->ac_number }}</option>');
    @endforeach
  }
});

$('#to').on('change', function() {
  var res = this.value;
  if (res == 'cash') {
    $('#toacc').html(" ");
    $("#toacc").append('<option label="choose one..">Choose one..</option>');
    $("#toacc").prop("disabled", true);
  }
  if (res == 'bkash') {
    $("#toacc").prop("disabled", false);
    $('#toacc').html(" ");
    $("#toacc").append('<option label="choose one..">Choose one..</option>');
    @foreach ($mobile as $rr)
      $("#toacc").append('<option value="{{ $rr->id }}">{{ $rr->ac_name."  __ A/C -".$rr->number }}</option>');
    @endforeach
  }
  if (res == 'bank') {
    $("#toacc").prop("disabled", false);
    $('#toacc').html(" ");
    $("#toacc").append('<option label="choose one..">Choose one..</option>');
    @foreach ($bank as $rr)
      $("#toacc").append('<option value="{{ $rr->id }}">{{ $rr->bank_name."  __ A/C -".$rr->ac_number }}</option>');
    @endforeach
  }
});

toastr.options = { "closeButton": true, "newestOnTop": true, "positionClass": "toast-top-right" };
$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

$('#contactform').submit(function(e) {
  var from = $("#payment").val();
  var acc = $("#acc").val();
  var amount = $("#amount").val();
  var date = $("#tbDate").val();
  var to = $("#to").val();
  var toacc = $("#toacc").val();
  var url = '{{ url('exchange_add') }}';
  e.preventDefault();
  $.ajax({
    url: url,
    method: 'POST',
    data: { from: from, acc: acc, amount: amount, date: date, to: to, toacc: toacc },
    success: function(response) {
      if (response.success) { toastr.success(response.success); document.getElementById("contactform").reset(); }
      else { toastr.error(response.error); }
    },
    error: function(error) { console.log(error); }
  });
});
</script>
@endpush
