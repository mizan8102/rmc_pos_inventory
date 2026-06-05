@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-percent"></i> Commission</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Commission Information</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-plus-circle"></i> Add Commission</h6>
    </div>
    <div class="card-body">
      <form action="{{ url('commisionadd') }}" method="post">
        @csrf
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Expense Invoice: <span class="tx-danger">*</span></label>
                <input type="text" name="invoice" readonly required class="form-control" value="{{ $invoice }}">
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Category: <span class="tx-danger">*</span></label>
                <select class="form-control" name="rid" required id="">
                  <option label="choose one..">choose one...</option>
                  <option value="comission">Comission</option>
                  <option value="gift">Gift</option>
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
                <label class="form-control-label">Date: <span class="tx-danger">*</span></label>
                <input type="text" name="date" id="tbDate" autocomplete="off" readonly required class="form-control" value="{{ date("d-m-Y") }}" placeholder="date">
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
                <label class="form-control-label">Amount: <span class="tx-danger">*</span></label>
                <input class="form-control @error('phone') is-invalid @enderror" id="" type="number" name="amount" required placeholder="amount">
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
                <label class="form-control-label">Details: <span class="tx-danger">*</span></label>
                <textarea class="form-control" name="details" id="" cols="" rows="3"></textarea>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Payment Method: <span class="tx-danger">*</span></label>
                <select class="form-control" name="payment" id="payment" required data-placeholder="Choose payment">
                  <option value="cash">Cash</option>
                  <option value="bank">Bank</option>
                  <option value="bkash">Mobile banking</option>
                </select>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Account: <span class="tx-danger">*</span></label>
                <select class="form-control" name="acc" id="acc" data-placeholder="Choose one..">
                  <option value="">choose one..</option>
                </select>
                <input type="text" id="transno" name="cheque" class="form-control" placeholder="cheque no/reff id">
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

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-list"></i> Commission List</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="datatable1" class="table display responsive nowrap">
          <thead>
            <tr>
              <th>Category</th>
              <th>Invoice</th>
              <th>Date</th>
              <th>Pay Method</th>
              <th>Amount</th>
              <th>Details</th>
              <th>#</th>
            </tr>
          </thead>
          @php use Carbon\Carbon; @endphp
          <tbody>
            @foreach ($ref as $sl)
              <tr>
                <td>{{ $sl->rid }}</td>
                @php
                  $ddate = Carbon::parse($sl->date)->format('d-m-Y');
                  $objectDate = (object) ['date' => $ddate];
                @endphp
                <td>{{ $ddate }}</td>
                <td>{{ $sl->invoice }}</td>
                <td>{{ $sl->event }}</td>
                <td>{{ $sl->amount }}</td>
                <td>{{ $sl->details }}</td>
                <td>
                  <button class="btn btn-sm btn-info" onclick="dataedit({{ json_encode($sl) }},{{ json_encode($objectDate) }})" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaldemo3"><i class="fa fa-pencil"></i> Edit</button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- Edit Modal --}}
  <div id="modaldemo3" class="modal fade">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content tx-size-sm">
        <div class="modal-header pd-x-20">
          <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Edit Commission Information</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body pd-20">
          <form action="{{ url('/editcomission') }}" method="post">
            @csrf
            <div class="form-layout">
              <div class="row mg-b-25">
                <div class="col-lg-4">
                  <div class="form-group">
                    <label class="form-control-label">Category: <span class="tx-danger">*</span></label>
                    <select class="form-control" name="catagory" required id="rrid">
                      <option label="choose one..">choose one...</option>
                      <option value="Comission">Comission</option>
                      <option value="Gift">Gift</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <label class="form-control-label">Date: <span class="tx-danger">*</span></label>
                    <input type="hidden" name="event" id="event" />
                    <input type="hidden" name="invoice" id="invoice" />
                    <input type="text" name="date" id="dated" autocomplete="off" class="form-control" placeholder="date">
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
                    <label class="form-control-label">Amount: <span class="tx-danger">*</span></label>
                    <input class="form-control @error('phone') is-invalid @enderror" id="amount" type="number" name="amount" required placeholder="amount">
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
                <div class="col-lg-12">
                  <div class="form-group">
                    <label class="form-control-label">Details: <span class="tx-danger">*</span></label>
                    <textarea class="form-control" name="details" id="details" cols="" rows="3"></textarea>
                  </div>
                </div>
              </div><!-- row -->
            </div><!-- form-layout -->
          </div><!-- modal-body -->
          <div class="modal-footer">
            <button type="submit" class="btn btn-info pd-x-20">Save changes</button>
            <button type="button" class="btn btn-secondary pd-x-20" data-bs-dismiss="modal">Close</button>
          </div>
        </form>
      </div>
    </div><!-- modal-dialog -->
  </div><!-- modal -->

</div>
@endsection

@push('script')
<script>
$("#acc").prop("disabled", true);
$('input[id$=tbDate]').datepicker({ dateFormat: 'dd-mm-yy' });

function dataedit(data, gd) {
  document.getElementById('event').value = data.event;
  document.getElementById('amount').value = data.amount;
  document.getElementById('invoice').value = data.invoice;
  document.getElementById("details").innerHTML = data.details;
  document.getElementById('dated').value = gd.date;
  $("#rrid option[value='"+data.rid+"']").attr("selected", "selected");
}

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
</script>
@endpush
