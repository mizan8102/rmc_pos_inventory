@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-exchange"></i> Invest</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Expenditure / Investment Information</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-plus-circle"></i> Invest Information</h6>
    </div>
    <div class="card-body">
      <form action="{{ url('investadd') }}" method="post">
        @csrf
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Category: <span class="tx-danger">*</span></label>
                <select name="catagory" required class="form-control" id="">
                  <option value="">choose one..</option>
                  <option value="expenditure">Expenditure</option>
                  <option value="capital">Capital</option>
                  <option value="invest">Invest</option>
                </select>
                @error('name')
                <div class="alert alert-danger" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                </div>
                @enderror
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Amount: <span class="tx-danger">*</span></label>
                <input class="form-control @error('name') is-invalid @enderror" required type="text" name="amount" id="" placeholder="amount">
                @error('name')
                <div class="alert alert-danger" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                </div>
                @enderror
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Date: <span class="tx-danger">*</span></label>
                <input class="form-control @error('phone') is-invalid @enderror" id="tbDate" value="{{ date("Y-m-d") }}" type="text" name="date" required>
                @error('phone')
                <div class="alert alert-danger" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                </div>
                @enderror
              </div>
            </div>
          </div><!-- row -->

          <div class="row mg-b-25">
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Details <span class="tx-danger">*</span></label>
                <textarea name="details" required class="form-control" id="" cols="" rows=""></textarea>
                @error('phone')
                <div class="alert alert-danger" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                </div>
                @enderror
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Payment method: <span class="tx-danger">*</span></label>
                <select name="payment" class="form-control" required id="payment">
                  <option value="cash">Cash</option>
                  <option value="bank">Bank</option>
                  <option value="bkash">Mobile Banking</option>
                </select>
                @error('address')
                <div class="alert alert-danger" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                </div>
                @enderror
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">A/C <span class="tx-danger" id="bng">*</span></label>
                <input class="form-control" type="hidden" name="bacc" id="bacc">
                <select class="form-control select2-show-search" name="acc" id="acc" style="width: 195px;" data-placeholder="Choose one..">
                  <option value="">choose one..</option>
                </select>
                @error('shop')
                <div class="alert alert-danger" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                </div>
                @enderror
              </div>
            </div>
          </div><!-- row -->

          <div class="form-layout-footer">
            <button class="btn btn-info mg-r-5" type="submit">Save</button>
          </div><!-- form-layout-footer -->
        </div><!-- form-layout -->
      </form>
    </div>
  </div>

</div>
@endsection

@push('script')
<script>
$('input[id$=tbDate]').datepicker({ dateFormat: 'dd-mm-yy' });
$("#acc").prop("disabled", true);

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
</script>
@endpush
