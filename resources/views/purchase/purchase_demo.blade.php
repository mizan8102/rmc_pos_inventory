@extends('layouts.app')
@section('content')
<script src="https://unpkg.com/gijgo@1.9.13/js/gijgo.min.js" type="text/javascript"></script>
<link href="https://unpkg.com/gijgo@1.9.13/css/gijgo.min.css" rel="stylesheet" type="text/css" />
<style>
.table, .table tr, .table td { background-color: rgb(241, 244, 255) !important; }
</style>

<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-shopping-bag"></i> Purchase</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Purchase Information</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h6 class="mb-0"><i class="fa fa-shopping-bag"></i> Product Purchases Information</h6>
      <div class="btn-group" role="group">
        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modaldemo3" style="cursor: pointer;"><i class="fa fa-plus"></i> New Product</button>
        <a href="{{ route("supplierinfo") }}" class="btn btn-warning btn-sm" style="cursor: pointer;"><i class="fa fa-plus"></i> New Supplier</a>
      </div>
    </div>
    <div class="card-body">
      <form action="{{ url('/purchaseInfoadd') }}" method="post">
        @csrf
        <div class="row">
          <div class="col-lg-3">
            <div class="form-group">
              <label class="form-control-label">Supplier name: <span class="tx-danger">*</span></label>
              <select class="select2-show-search form-control" style="width: 250px;" required name="sup_id" id="sup_id" data-placeholder="Choose suppliers">
                <option label="Choose one">Choose one..</option>
                @foreach ($supplier as $row)
                  <option value="{{ $row->id }}">{{ $row->sup_name }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group">
              <label class="form-control-label">Bill Date: <span class="tx-danger">*</span></label>
              <input id="datepicker" readonly class="form-control" name="date" placeholder=" date" value="{{ date("d-m-Y") }}" />
              <script>
                $('#datepicker').datepicker({ format: 'dd-mm-yyyy' });
              </script>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group mg-b-10-force">
              <label class="form-control-label">Bill Number: <span class="tx-danger">*</span></label>
              <input type="number" class="form-control" required name="bill_no" value="{{ $invoice }}" readonly autocomplete="off" placeholder="bill number">
            </div>
          </div>
          <div class="col-lg-3">
            <div class="form-group mg-b-10-force">
              <label class="form-control-label">Chalan Number: <span class="tx-danger">*</span></label>
              <input type="number" class="form-control" required name="chalan" autocomplete="off" placeholder="chalan number">
            </div>
          </div>
        </div><!-- row -->

        <div class="row mg-b-20 pd-15">
          <div class="col-md-12">
            <div class="table-responsive">
              <table class="table table-bordered display responsive" id="tab_logic">
                <thead>
                  <tr>
                    <th class="text-center">Sl.NO</th>
                    <th class="text-center">Product</th>
                    <th class="text-center">Dipo</th>
                    <th class="text-center">Qty(pckg)</th>
                    <th class="text-center">Price(1 lte)</th>
                    <th class="text-center">Price</th>
                    <th class="text-center">Avg Sales Price</th>
                    <th class="text-center">Min Sales Price</th>
                    <th class="text-center">Total</th>
                  </tr>
                </thead>
                <tbody id="cc">
                  <tr id='addr0'>
                    <td style="text-align: center;">1</td>
                    <td>
                      <select class="select2-show-search form-control pro" required style="width: 180px;" id="pro_id" data-placeholder="Choose products">
                        <option label="Choose one">Choose product..</option>
                        @foreach ($product as $row)
                          @if($row->kg)
                          <option value="{{ $row->id."//".$row->kg }}">{{ $row->pro_name.'-'.$row->kg." Kg" }}</option>
                          @else
                          <option value="{{ $row->id."//".$row->liter }}">{{ $row->pro_name.'-'.$row->liter." Liter" }}</option>
                          @endif
                        @endforeach
                      </select>
                      <input type="hidden" name="pro_id[]" class="pro_id" name="" id="">
                      <input type="hidden" class="product_t" name="" id="">
                    </td>
                    <td>
                      <select class="form-control" required name="dipo[]" style="width: 100px;" id="catagory" data-placeholder="Choose dipo">
                        <option label="choose one.."></option>
                        @foreach ($dipo as $row)
                          <option value="{{ $row->id }}">{{ $row->dipo_name }}</option>
                        @endforeach
                      </select>
                      <input type="hidden" name='ref[]' value="1" placeholder='ref' class="form-control ref" step="0" min="0"/>
                    </td>
                    <td><input type="number" name='qty[]' required placeholder='Qty(pckg)' class="form-control qty" step="0" min="0"/></td>
                    <td><input type="number" placeholder='Price(unit Ltr)' onkeyup="testenable()" required class="form-control price" step="0.00" min="0"/></td>
                    <td><input type="number" name='price[]' placeholder='Price' readonly required class="form-control pricePckg" step="0.00" min="0"/></td>
                    <td><input type="number" name='averprice[]' placeholder=' avg sales price' required class="form-control price" step="0.00" min="0"/></td>
                    <td><input type="number" name='minprice[]' placeholder='min price' required class="form-control price" step="0.00" min="0"/></td>
                    <td><input type="number" style="width: 80px;" name='total[]' placeholder='0.00' required class="form-control total" readonly/></td>
                  </tr>
                  <tr id='addr1'></tr>
                </tbody>
                <tfoot>
                  <tr>
                    <td colspan="9">
                      <a href="javascript:;" id="add_row" class="btn btn-info pull-left">Add Row</a>
                      <a href="javascript:;" id='delete_row' class="btn btn-danger pull-right">Delete Row</a>
                    </td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </div>
        </div>

        <div class="row mt-5">
          <div class="col-md-6 mg-t-20 mg-md-t-0">
            <div class="card">
              <div class="card-header bg-primary">
                <i class="fa fa-paypal" style="font-size: 30px;"></i>&nbsp;&nbsp; Payment Method
              </div>
              <div class="card-body">
                <div class="row mg-t-20">
                  <label class="col-sm-4 form-control-label">Payment Method: <span class="tx-danger">*</span></label>
                  <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                    <select class="form-control select2-show-search" required name="payment" style="width: 295px;" id="payment" data-placeholder="Choose payment">
                      <option value="cash">Cash</option>
                      <option value="bank">Bank</option>
                      <option value="bkash">Mobile banking</option>
                    </select>
                  </div>
                </div>
                <div class="row mg-t-20">
                  <label class="col-sm-4 form-control-label">Mobile/Bank Type <span class="tx-danger" id="bng">*</span></label>
                  <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                    <input class="form-control" type="hidden" name="bacc" id="bacc">
                    <select class="form-control select2-show-search" name="acc" id="acc" style="width: 295px;" data-placeholder="Choose one..">
                      <option value="">choose one..</option>
                    </select>
                    <input type="text" id="transno" name="cheque" class="form-control" placeholder="cheque no/reff id">
                  </div>
                </div>
                <div class="row">
                  <button type="submit" class="btn btn-info" style="width: 100px;">save</button>
                </div>
              </div><!-- card-body -->
            </div><!-- card -->
          </div>

          <div class="col-md-6">
            <div class="table-responsive">
              <table class="table table-bordered table-hover" id="tab_logic_total">
                <tbody>
                  <tr>
                    <th class="text-center">Sub Total</th>
                    <td class="text-center"><input type="number" name='sub_total' placeholder='0.00' class="form-control" id="sub_total" readonly/></td>
                    <th class="text-center">Tax</th>
                    <td class="text-center">
                      <div class="input-group mb-2 mb-sm-0">
                        <input type="number" class="form-control" id="tax" placeholder="0">
                        <div class="input-group-addon">%</div>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <th class="text-center">Tax Amount</th>
                    <td class="text-center"><input type="number" name='tax_amount' id="tax_amount" placeholder='0.00' class="form-control" readonly/></td>
                    <th class="text-center">Old Due</th>
                    <td class="text-center"><input type="number" name='oldamount' id="oldamount" placeholder='0.00' class="form-control" readonly/></td>
                  </tr>
                  <tr>
                    <th class="text-center">Discount</th>
                    <td class="text-center"><input type="number" value="0.00" name='discount' id="discount" placeholder='0.00' class="form-control"/></td>
                    <th class="text-center">Grand Total</th>
                    <td class="text-center"><input type="number" name='total_amount' id="total_amount" placeholder='0.00' class="form-control" readonly/></td>
                  </tr>
                  <tr>
                    <th class="text-center">Paid Amount</th>
                    <td class="text-center"><input type="number" autocomplete="off" value="0" name='paid' id="paid" onkeyup="paidamount()" placeholder='0.00' class="form-control"/></td>
                    <th class="text-center">Due Amount</th>
                    <td class="text-center"><input type="number" name='due' id="due" readonly placeholder='0.00' class="form-control"/></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>

</div>

{{-- Add Product Modal --}}
<div id="modaldemo3" class="modal fade">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content tx-size-sm">
      <div class="modal-header pd-x-20">
        <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Add Product</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pd-20">
        <form action="{{ url('/productadd') }}" method="post">
          @csrf
          <div class="form-layout">
            <div class="row mg-b-25">
              <div class="col-lg-4">
                <div class="form-group">
                  <label class="form-control-label">Product Name: <span class="tx-danger">*</span></label>
                  <input type="text" class="form-control" name="pro_name" required placeholder="Enter product name">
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
                  <label class="form-control-label">Category: <span class="tx-danger">*</span></label>
                  @php $cat = DB::table('catagories')->get(); @endphp
                  <select class="form-control" name="cat_id" data-placeholder="Choose category">
                    <option label="Choose one"></option>
                    @foreach ($cat as $ct)
                      <option value="{{ $ct->id }}">{{ $ct->cat_name }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label class="form-control-label">Weight/liter: <span class="tx-danger">*</span></label>
                  <input type="number" value="" name="qty" placeholder="weight/liter" required class="form-control">
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label class="form-control-label">Scale: <span class="tx-danger">*</span></label>
                  <select class="form-control" name="scale" data-placeholder="Choose scale">
                    <option value="liter">Liter</option>
                    <option value="kg">KG</option>
                  </select>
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

@endsection

@push('script')
<script>
function testenable() { $("#paid").prop('disabled', false); }

$(document).ready(function() {
  $("#discount").prop('disabled', true);
  $("#paid").prop('disabled', true);
  $("#pro_id").prop("disabled", true);
  $("#acc").prop("disabled", true);
});

$('#sup_id').on('change', function() {
  var res = this.value;
  getoldamount(res);
  $("#pro_id").prop("disabled", false);
  $("#discount").prop('disabled', false);
});

function getoldamount(id) {
  document.getElementById('oldamount').value = 0;
  var mm = id;
  var url = '{{ url('getoldamount') }}';
  $.ajax({
    type: "GET",
    url: url,
    data: { id: mm },
    dataType: "json",
    success: function(response) {
      var sum = 0;
      sum = response.getoldamount.due;
      document.getElementById('oldamount').value = sum;
    }
  });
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
    $("#transno").show();
    $("#acc").prop("disabled", false);
    $('#acc').html(" ");
    $("#acc").append('<option label="choose one..">Choose one..</option>');
    @foreach ($mobile as $rr)
      $("#acc").append('<option value="{{ $rr->id }}">{{ $rr->ac_name."  __ A/C -".$rr->number }}</option>');
    @endforeach
  }
  if (res == 'bank') {
    $("#transno").show();
    $("#acc").prop("disabled", false);
    $('#acc').html(" ");
    $("#acc").append('<option label="choose one..">Choose one..</option>');
    @foreach ($bank as $rr)
      $("#acc").append('<option value="{{ $rr->id }}">{{ $rr->bank_name."  __ A/C -".$rr->ac_number }}</option>');
    @endforeach
  }
});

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
  $('#tab_logic tbody').on('keyup change', function() { calc(); });
  $('#tax').on('keyup change', function() { calc_total(); });
  $('#discount').on('keyup change', function() { calc_total(); });
});

function calc() {
  $('#tab_logic tbody tr').each(function(i, element) {
    var html = $(this).html();
    if (html != '') {
      var qty = $(this).find('.qty').val();
      var price = $(this).find('.price').val();
      var proId = $(this).find('.pro').val();
      var ar = proId.split("//");
      $(this).find('.pro_id').val(ar[0]);
      $(this).find('.pricePckg').val(price * ar[1]);
      var pricPckg = $(this).find('.pricePckg').val();
      $(this).find('.total').val(qty * pricPckg);
      calc_total();
    }
  });
}

function calc_total() {
  total = 0;
  var ttam = 0;
  $('.total').each(function() { total += parseInt($(this).val()); });
  var olddue = parseInt(document.getElementById('oldamount').value);
  var discount = parseInt(document.getElementById('discount').value);
  $('#sub_total').val(total.toFixed(2));
  tax_sum = total / 100 * $('#tax').val();
  $('#tax_amount').val(tax_sum.toFixed(2));
  ttam = tax_sum + total + olddue - discount;
  $('#total_amount').val((ttam).toFixed(2));
  var paid = $("#paid").val();
  $totalam = ttam - paid;
  $("#due").val($totalam);
}

function paidamount() {
  document.getElementById('due').value = parseInt(document.getElementById('total_amount').value - parseInt(document.getElementById('paid').value));
}
</script>
@endpush
