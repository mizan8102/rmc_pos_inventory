@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/salestable.css') }}">

<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-shopping-cart"></i> Sales</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Sales Information</span>
      </div>
    </div>
  </div>

  {{-- Sales Form Card --}}
  <div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h6 class="mb-0"><i class="fa fa-shopping-cart"></i> Sales Information</h6>
      <div class="btn-group">
        <a href="javascript:;" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modaldemo3">
          <i class="fa fa-plus-circle"></i> New Customer
        </a>
        <a type="button" href="{{ route('sales.history') }}" class="btn btn-secondary btn-sm">Manage Sales</a>
      </div>
    </div>
    <div class="card-body">
      <form id="contactform" method="post">
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-3">
              <div class="form-group">
                <label class="form-control-label">Bill no: <span class="tx-danger">*</span></label>
                <input class="form-control" value="{{ $invoice }}" readonly type="text" name="bill_no" id="bill_no" placeholder="bill">
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label class="form-control-label">Customer: <span class="tx-danger">*</span></label>
                <select class="select2-show-search form-control" required name="customer" id="customer" data-placeholder="Choose customer">
                  <option label="Choose one">Choose one...</option>
                  @foreach ($customer as $row)
                    <option value="{{ $row->id }}">{{ $row->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label class="form-control-label">Employee: <span class="tx-danger">*</span></label>
                <select class="select2-show-search form-control" required name="employee" id="employee" data-placeholder="Choose employee">
                  <option label="Choose one">Choose one...</option>
                  @foreach ($employee as $row)
                    <option value="{{ $row->id }}">{{ $row->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label class="form-control-label">Delivery Place: <span class="tx-danger">*</span></label>
                <input class="form-control" type="text" name="deli" required id="dili" value="" placeholder="Enter delivery place">
              </div>
            </div>
          </div><!-- row -->
          <div class="row mg-b-25">
            <div class="col-lg-3">
              <div class="form-group">
                <label class="form-control-label">Date: <span class="tx-danger">*</span></label>
                <input type="text" class="form-control" required value="{{ date("d-m-Y") }}" id="tbDate" name="date" placeholder="date">
              </div>
            </div>
          </div><!-- row -->
        </div><!-- form-layout -->

        <div class="card mb-3">
          <div class="card-body">
            <div class="row">
              <div class="col-lg-2">
                <div class="form-group">
                  <label class="form-control-label">Category:</label>
                  <select class="select2-show-search form-control" required name="catagory" id="catagory" data-placeholder="Choose category">
                  </select>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label class="form-control-label">Product:</label>
                  <select class="select2-show-search form-control" style="width: 250px;" required name="pro_id" id="pro_id" data-placeholder="Choose product">
                    <option label="Choose one">Choose one...</option>
                  </select>
                </div>
              </div>
              <input type="hidden" required name="pid" id="pid">
              <input type="hidden" required name="reff_id" id="ref_id">
              <input type="hidden" required name="m_price" id="m_price">
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Product stock:</label>
                  <input class="form-control" type="number" name="stock" id="stock" required readonly placeholder="stock">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Dipo:</label>
                  <input class="form-control" type="hidden" required name="dipo" id="dipo">
                  <input class="form-control" type="text" required readonly name="diponame" id="diponame">
                </div>
              </div>
            </div><!-- row -->
            <div class="row mg-t-0">
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Product price:</label>
                  <input class="form-control" type="number" name="salesprice" id="salesprice" required placeholder="sales price">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Quantity:</label>
                  <input class="form-control" type="number" onkeyup="tcounter()" value="" name="qty" required id="qty" placeholder="quantity">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Total:</label>
                  <input class="form-control" type="number" name="total" required readonly id="total" placeholder="total">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <div class="float mt-4 ml-3">
                    <button type="submit" class="btn btn-info" id="add-row">
                      <span class="fa fa-plus"></span>
                    </button>
                  </div>
                </div>
              </div>
            </div><!--row-->
          </div>
        </div>

        <table class="table table-bordered">
          <thead>
            <th style="text-align: center;">ACTION</th>
            <th style="text-align: center;">PRODUCT</th>
            <th style="text-align: center;">QTY</th>
            <th style="text-align: center;">TOTAL(LTR/KG)</th>
            <th style="text-align: center;">UNIT PRICE</th>
            <th style="text-align: center;">AMOUNT</th>
          </thead>
          <tbody id="table-body"></tbody>
        </table>

        <div id="sum">
          <input type="text" name="" readonly id="billtotal" value="৳ 0.00"
            style="text-align: right; font-weight: bold; background: transparent; font-size: 15px; border: none; outline: none;">
        </div>

      </form>

      {{-- Payment form --}}
      <div class="card mt-3">
        <div class="card-body">
          <form action="{{ url('add_sales') }}" method="post">
            @csrf
            <div class="row">
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Discount:</label>
                  <input class="form-control" type="number" value="0" required onkeyup="mydiscount()" name="discount" id="discount" placeholder="Discount">
                  <input class="form-control" type="hidden" required name="date" id="date">
                  <input class="form-control" type="hidden" required name="count_pro" id="count_pro">
                  <input class="form-control" type="hidden" required name="subtotal" id="subtotal">
                  <input class="form-control" type="hidden" required name="bill_no" id="bill_noo">
                  <input class="form-control" type="hidden" required name="cus_id" id="cus_ido">
                  <input class="form-control" type="hidden" required name="dilivery" id="dilivery">
                  <input class="form-control" type="hidden" required name="employee" id="employeee">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Old Due:</label>
                  <input class="form-control" type="number" readonly value="0" required name="olddue" id="olddue" placeholder="old due">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Total amount:</label>
                  <input class="form-control" type="number" name="totalamount" required id="totalamount" readonly placeholder="total amount">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Paid amount:</label>
                  <input class="form-control" type="number" value="0" name="paid" required id="paid" onkeyup="duecheck()" placeholder="paid">
                </div>
              </div>
            </div><!-- row -->
            <div class="row mg-t-0">
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Due:</label>
                  <input class="form-control" type="number" required readonly name="due" id="due" placeholder="due">
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Payment Method:</label>
                  <select class="form-control select2-show-search" required name="payment" style="width: 205px;" id="payment" data-placeholder="Choose payment">
                    <option value="cash">Cash</option>
                    <option value="bank">Bank</option>
                    <option value="bkash">Mobile banking</option>
                  </select>
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Account:</label>
                  <input class="form-control" type="hidden" name="bacc" id="bacc">
                  <select class="form-control select2-show-search" name="acc" id="acc" style="width: 235px;" data-placeholder="Choose one..">
                    <option value="">choose one..</option>
                  </select>
                  <input type="text" id="transno" name="cheque" class="form-control" placeholder="cheque no/reff id">
                </div>
              </div>
              <div class="col-lg-1 ml-2">
                <div class="form-group mt-4">
                  <button class="btn btn-info mg-r-5" type="submit" id="save_data" style="cursor: pointer">Submit</button>
                </div>
              </div>
            </div><!--row-->
          </form>
        </div>
      </div>

    </div>
  </div>

</div>

{{-- New Customer Modal --}}
<div id="modaldemo3" class="modal fade">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content tx-size-sm">
      <div class="modal-header pd-x-20">
        <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold"><i class="fa fa-plus-circle"></i> New Customer Information</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pd-20">
        <form action="{{ url('/customeradd') }}" method="post">
          @csrf
          <div class="form-layout">
            <div class="row mg-b-25">
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Name: <span class="tx-danger">*</span></label>
                  <input class="form-control @error('name') is-invalid @enderror" required type="text" name="name" value="" id="name" placeholder="name">
                  @error('name')
                  <div class="alert alert-danger" role="alert">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                  </div>
                  @enderror
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Phone number: <span class="tx-danger">*</span></label>
                  <input class="form-control @error('phone') is-invalid @enderror" id="phone" type="number" name="phone" value="" required placeholder="phone number">
                  @error('phone')
                  <div class="alert alert-danger" role="alert">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                  </div>
                  @enderror
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Address: <span class="tx-danger">*</span></label>
                  <input class="form-control @error('address') is-invalid @enderror" id="address" type="text" required name="address" value="" placeholder="address">
                  <input class="form-control" type="hidden" name="id" id="cid">
                  @error('address')
                  <div class="alert alert-danger" role="alert">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                  </div>
                  @enderror
                </div>
              </div>
              <div class="col-lg-3">
                <div class="form-group">
                  <label class="form-control-label">Details: <span class="tx-danger">*</span></label>
                  <input class="form-control @error('address') is-invalid @enderror" id="details" type="text" required name="details" value="" placeholder="details">
                  <input class="form-control" type="hidden" name="id" id="cid">
                  @error('address')
                  <div class="alert alert-danger" role="alert">
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                  </div>
                  @enderror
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

{{-- Stock Out Modal --}}
<div class="modal fade" id="modalConfirmDelete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-notify modal-danger" role="document">
    <div class="modal-content text-center">
      <div class="modal-header d-flex justify-content-center white bg-danger">
        <h2><p class="heading" style="color: white; font-family: 'Times New Roman', Times, serif">Stock Out</p></h2>
      </div>
      <div class="modal-body">
        <h3><p>Product isn't available</p></h3>
        <i class="fa fa-times fa-4x animated rotateIn" style="color: red;"></i>
      </div>
      <div class="modal-footer flex-center bg-danger">
        <a href="{{ route('purchase.add') }}" class="btn btn-info">purchase</a>
        <a type="button" class="btn btn-info waves-effect" data-bs-dismiss="modal" style="color: white;">cancel</a>
      </div>
    </div>
  </div>
</div>

@endsection

@push('script')
<script>
$('#salesprice').on('change', function() { salesMinprice(); });
$('#qty').on('change', function() { counttotal(); });

fetchCatagory();

function salesMinprice() {
  var salesprice = document.getElementById('salesprice').value;
  var m_price = document.getElementById('m_price').value;
  if (parseInt(m_price) > parseInt(salesprice)) {
    document.getElementById('salesprice').focus();
    document.getElementById('salesprice').value = m_price;
    alert("You can't sell product at this price \n please increase your sales price");
  }
}

function fetchCatagory() {
  var url = '{{ url('catagoryfetch') }}';
  $.ajax({
    type: "GET",
    url: url,
    dataType: "json",
    success: function(response) {
      $('#catagory').html(" ");
      $("#catagory").append('<option label="choose one..">Choose one...</option>');
      $.each(response.catagory, function(ss, vv) {
        $("#catagory").append('<option value="' + vv.id + '">' + vv.cat_name + '</option>');
      });
    }
  });
}

$('#customer').on('change', function() {
  var res = this.value;
  getoldamount(res);
});

function getoldamount(id) {
  var mm = id;
  var url = '{{ url('salesamountdue') }}';
  $.ajax({
    type: "GET",
    url: url,
    data: { id: mm },
    dataType: "json",
    success: function(response) {
      var sum = 0;
      sum = response.getoldamount.due;
      document.getElementById('olddue').value = sum;
    }
  });
}

const tBody = document.getElementById("table-body");

addNewRow = () => {
  const row = document.createElement("tr");
  row.className = "single-row";
  row.innerHTML = `<td><input type="text" placeholder="Product name" class="product left"></td>
                  <td><input type="number" placeholder="0" name="unit" class="unit" id="unit" onkeyup="getInput()"></td>
                  <td><input type="number" placeholder="0" name="price" class="price" id="price" onkeyup="getInput()"></td>
                  <td><input type="number" placeholder="0" name="amount" class="amount" id="amount" disabled></td>
                  <td style="text-align: right;"><span class="material-icons" action="delete">delete_outline</span></td>`;
  tBody.insertBefore(row, tBody.lastElementChild.previousSibling);
};

$('input[id$=tbDate]').datepicker({ dateFormat: 'dd-mm-yy' });

document.getElementById("add-row").addEventListener("click", (e) => {
  var bill = document.getElementById('bill_no').value;
  var cus = document.getElementById('customer').value;
  document.getElementById("bill_noo").value = bill;
  document.getElementById("cus_ido").value = cus;
  document.getElementById('dilivery').value = document.getElementById('dili').value;
  document.getElementById('employeee').value = document.getElementById('employee').value;
  document.getElementById('date').value = document.getElementById('tbDate').value;
});

setData = (sum) => {
  var sub = sum;
  var dis = $("#discount").val();
  var old = $("#olddue").val();
  var total = parseInt(sub) + parseInt(old) - parseInt(dis);
  $("#totalamount").val(total);
  var paid = $("#paid").val();
  var due = parseInt(total) - parseInt(paid);
  $("#due").val(due);
};

function mydiscount() {
  var total = parseInt(document.getElementById('subtotal').value) + parseInt(document.getElementById('olddue').value) - parseInt(document.getElementById('discount').value);
  document.getElementById('totalamount').value = total;
  due = total - parseInt($("#paid").val());
  $("#due").val(due);
}

function duecheck() {
  document.getElementById('due').value = parseInt(document.getElementById('totalamount').value) - parseInt(document.getElementById('paid').value);
}

$(function() {
  'use strict';
  $('.select2').select2({ minimumResultsForSearch: Infinity });
  $('.select2-show-search').select2({ minimumResultsForSearch: '' });
  $('.select2-tag').select2({ tags: true, tokenSeparators: [',', ' '] });
});

$('#catagory').on('change', function() {
  var res = this.value;
  product(res);
});

function product(id) {
  var mm = id;
  var url = '{{ url('showproduct') }}';
  $.ajax({
    type: "GET",
    url: url,
    data: { id: mm },
    dataType: "json",
    success: function(response) {
      $('#pro_id').html(" ");
      $("#pro_id").append('<option label="choose one..">Choose one...</option>');
      $.each(response.pur, function(key, item) {
        let sq = 0;
        let st = 0;
        if (item.sQuant == null) { sq = 0; } else { sq = item.sQuant; }
        st = parseInt(item.puQuant) - parseInt(sq);
        if (st > 0) {
          if (item.kg != null) {
            $("#pro_id").append('<option value="' + item.pid + '\\' + item.voucher_id + '\\' + item.a_price + '\\' + item.m_price + '\\' + item.stock + '\\' + item.puQuant + '\\' + item.dipoid + '\\' + item.dipo_name + '">' + item.pro_name + '-' + item.kg + ' kg__(min-' + item.m_price + '/ avg-' + item.a_price + ')</option>');
          } else {
            $("#pro_id").append('<option value="' + item.pid + '\\' + item.voucher_id + '\\' + item.a_price + '\\' + item.m_price + '\\' + item.stock + '\\' + item.puQuant + '\\' + item.dipoid + '\\' + item.dipo_name + '">' + item.pro_name + '-' + item.liter + ' Liter__(min-' + item.m_price + '/ avg-' + item.a_price + ')</option>');
          }
        }
      });
    }
  });
}

$('#pro_id').on('change', function() {
  var res = "";
  document.getElementById('pid').value = "";
  document.getElementById('ref_id').value = "";
  document.getElementById('salesprice').value = "";
  document.getElementById('m_price').value = "";
  document.getElementById('dipo').value = "";
  document.getElementById('diponame').value = "";
  res = this.value.split('\\');
  document.getElementById('pid').value = res[0];
  document.getElementById('ref_id').value = res[1];
  document.getElementById('salesprice').value = res[2];
  document.getElementById('m_price').value = res[3];
  let va = res[4];
  let mm = parseInt(va);
  if (mm > 0) { document.getElementById('stock').value = res[4]; } else { document.getElementById('stock').value = res[5]; }
  document.getElementById('dipo').value = res[6];
  document.getElementById('diponame').value = res[7];
});

function tcounter() {
  document.getElementById('total').value = document.getElementById('salesprice').value * document.getElementById('qty').value;
}

function counttotal() {
  var stock = document.getElementById('stock').value;
  var qty = document.getElementById('qty').value;
  if (stock < qty) {
    $("#modalConfirmDelete").modal();
    document.getElementById('qty').value = "";
    document.getElementById('qty').focus();
  }
}

$(function() {
  toastr.options = { "closeButton": true, "newestOnTop": true, "positionClass": "toast-top-right" };
  $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });
  $('#contactform').submit(function(e) {
    e.preventDefault();
    var data = $(this).serialize();
    var url = '{{ url('sales_add') }}';
    $.ajax({
      url: url,
      method: 'POST',
      data: data,
      success: function(response) {
        if (response.success) { toastr.success(response.success); fetchsales(); emptInput(); }
        else { toastr.error(response.error); }
      },
      error: function(error) { console.log(error); }
    });
  });
});

function fetchsales() {
  var mm = document.getElementById('bill_no').value;
  var url = '{{ url('viewbillpro') }}';
  $.ajax({
    type: "GET",
    url: url,
    data: { id: mm },
    dataType: "json",
    success: function(response) {
      $('#table-body').html(" ");
      document.getElementById('billtotal').value = 0;
      document.getElementById('subtotal').value = 0;
      document.getElementById('count_pro').value = 0;
      var sum = 0;
      var a = 0;
      var ssb = 0;
      var mmg = "";
      $.each(response.pro, function(ss, vv) {
        if (vv.kg == null) { ssb = vv.liter; mmg = "liter"; } else { ssb = vv.kg; mmg = "kg"; }
        $('#table-body').append('<tr class="single-row"><td style="text-align: center;"><button class="btn btn-danger delete" value="' + vv.id + '" ><span class="material-icons" action="delete">delete_outline</span></button></td><td style="text-align: center;">' + vv.pro_name + '-' + ssb + mmg + '</td><td style="text-align: center;">' + vv.quantity + '</td><td style="text-align: center;">' + vv.quantity * ssb + '</td><td style="text-align: center;">৳ ' + vv.price + '</td> <td style="text-align: center;">৳ ' + vv.total + '</td> </tr>');
        sum = sum + parseFloat(vv.total);
        a++;
      });
      document.getElementById('billtotal').value = '৳ ' + sum + '.00';
      document.getElementById('subtotal').value = sum;
      document.getElementById('count_pro').value = a;
      setData(sum);
    }
  });
}

$(document).ready(function() {
  $(document).on("click", ".delete", function() {
    var $ele = $(this).parent().parent();
    var id = $(this).val();
    var mm = id;
    var url = '{{ url('deletepro') }}';
    $.ajax({
      type: "GET",
      url: url,
      data: { id: mm },
      dataType: "json",
      success: function(response) {
        if (response.success) { toastr.success(response.success); fetchsales(); }
        else { toastr.error(response.error); }
      }
    });
  });
});

function emptInput() {
  document.getElementById('salesprice').value = "";
  document.getElementById('qty').value = " ";
  document.getElementById('total').value = " ";
  document.getElementById('stock').value = " ";
  $('#pro_id').html(" ");
  $("#pro_id").append('<option label="choose one..">Choose one...</option>');
  fetchCatagory();
}

$("#acc").prop("disabled", true);
$("#transno").hide();
$('#payment').on('change', function() {
  var res = this.value;
  if (res == 'cash') {
    $('#acc').html(" ");
    $("#transno").hide();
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
