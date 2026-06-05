@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-money"></i> Manage Expense</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Manage Expense</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-plus-circle"></i> Add Expense</h6>
    </div>
    <div class="card-body">
      <div class="form-layout">
        <form action="{{ url('addexpense') }}" method="post">
          @csrf
          <div class="row mg-b-25">
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Expense Voucher: <span class="tx-danger">*</span></label>
                <input type="text" readonly class="form-control" required name="invoice" value="{{ $invoice }}">
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Date:</label>
                <div class="input-group">
                  @php $cuDate = date("d-m-Y"); @endphp
                  <span class="input-group-addon"><i class="icon ion-calendar tx-16 lh-0 op-6"></i></span>
                  <input type="text" class="form-control" required name="date" value="{{ $cuDate }}" id="tbDate">
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Expense Item: <span class="tx-danger">*</span></label>
                <select class="form-control" name="item" required id="">
                  <option value="">choose one..</option>
                  @foreach ($exp as $ex)
                    <option value="{{ $ex->id }}">{{ $ex->item }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Expense Amount: <span class="tx-danger">*</span></label>
                <input class="form-control" type="number" required name="amount" value="" placeholder="Enter amount">
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Details: <span class="tx-danger">*</span></label>
                <textarea name="details" class="form-control" id="" cols="30" rows="3"></textarea>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Payment Method:</label>
                <select name="payment" class="form-control" required id="payment">
                  <option value="cash">Cash</option>
                  <option value="bank">Bank</option>
                  <option value="bkash">Mobile Banking</option>
                </select>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Mobile/Bank Type <span class="tx-danger">*</span></label>
                <select class="form-control select2-show-search" name="acc" id="acc" data-placeholder="Choose one..">
                  <option value="">choose one..</option>
                </select>
                <input type="text" id="transno" name="cheque" class="form-control" placeholder="cheque no/reff id">
              </div>
            </div>
          </div><!-- row -->
          <div class="form-layout-footer">
            <button class="btn btn-info mg-r-5" type="submit">Submit</button>
          </div><!-- form-layout-footer -->
        </form>
      </div><!-- form-layout -->
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-list"></i> Manage Expense</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="datatable1" class="table display responsive nowrap">
          <thead>
            <tr>
              <th>SL.No</th>
              <th>Date</th>
              <th>Voucher</th>
              <th>Expense Item</th>
              <th>Details</th>
              <th>Amount</th>
              <th>#</th>
            </tr>
          </thead>
          <tbody>
            @php
              use Carbon\Carbon;
              $i = 1;
              $sum = 0;
            @endphp
            @foreach ($te as $sl)
              <tr>
                @php
                  $ddate = Carbon::parse($sl->date)->format('d-m-Y');
                  $objectDate = (object) ['date' => $ddate];
                @endphp
                <td>{{ $i++ }}</td>
                <td>{{ $ddate }}</td>
                <td>{{ $sl->invoice_expense }}</td>
                <td>{{ $sl->itt }}</td>
                <td>{{ $sl->details }}</td>
                <td>৳{{ $sl->amount }}</td>
                <td>
                  <a href="" class="btn btn-sm btn-info" data-bs-toggle="modal" onclick="datacheck({{ json_encode($sl) }},{{ json_encode($objectDate) }})" data-bs-target="#modaldemo3"><i class="fa fa-pencil"></i></a>
                </td>
                @php $sum = $sum + intval($sl->amount); @endphp
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <td colspan="5">Total Expenses Amount</td>
              <td style="font-size: 20px;">৳ {{ $sum }}</td>
              <td></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>

  {{-- Edit Modal --}}
  <div id="modaldemo3" class="modal fade">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content tx-size-sm">
        <div class="modal-header pd-x-20">
          <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Edit Expenses Information</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ url('/editExpense') }}" method="post">
          <div class="modal-body pd-20">
            @csrf
            <div class="form-layout">
              <div class="row mg-b-25">
                <div class="col-lg-6">
                  <label class="form-control-label">Item:</label>
                  <select name="item" id="catagory" class="form-control">
                    <option value="">choose one..</option>
                    @foreach ($exp as $ex)
                      <option value="{{ $ex->id }}">{{ $ex->item }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-lg-6">
                  <label class="form-control-label">Date: <span class="tx-danger">*</span></label>
                  <input class="form-control tddcate" type="text" required name="date" id="tbDate" placeholder="date">
                  <input class="form-control" type="hidden" readonly required name="payment" id="eventty">
                  <input class="form-control" type="text" readonly required name="invoice" id="invoice">
                </div>
              </div><!-- row -->
              <div class="row mg-b-25">
                <div class="col-lg-6">
                  <label class="form-control-label">Amount:</label>
                  <input class="form-control" type="number" id="sssalary" name="amount" required placeholder="Enter amount">
                </div>
                <div class="col-lg-6">
                  <label class="form-control-label">Description</label>
                  <input type="text" id="detailssfd" name="details" class="form-control"/>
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

function datacheck(mm, dateF) {
  $("#invoice").val(mm.invoice_expense);
  $(".tddcate").val(dateF.date);
  $("#sssalary").val(mm.amount);
  $("#detailssfd").val(mm.details);
  $("#eventty").val(mm.event);
  $("#catagory option[value='"+mm.item+"']").attr("selected", "selected");
}

$('input[id$=tbDate]').datepicker({ dateFormat: 'dd-mm-yy' });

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
    $("#transno").show();
    $('#acc').html(" ");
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
