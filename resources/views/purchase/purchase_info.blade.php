@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-shopping-bag"></i> Purchase Information</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Purchase Information</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-plus-circle"></i> Purchase Information</h6>
    </div>
    <div class="card-body">
      <form id="contactform" method="post">
        <div class="d-flex align-items-center justify-content-center bg-info-100 ht-md-80 bd pd-x-20" style="background-color: #72b8f1">
          <div class="d-md-flex pd-y-20 pd-md-y-0">
            <select class="select2-show-search form-control mg-md-l-10 mg-t-10 mg-md-t-0" name="sup_id" id="sup_id" required data-placeholder="Choose suppliers">
              <option label="Choose one"></option>
              @foreach ($supplier as $row)
                <option value="{{ $row->id }}">{{ $row->sup_name }}</option>
              @endforeach
            </select>
            <input type="text" class="form-control mg-md-l-10 mg-t-10 mg-md-t-0" name="voucher_id" id="ver_input" required placeholder="Voucher No">
            @php $cuDate = date("d-m-Y"); @endphp
            <input type="text" class="form-control mg-md-l-10 mg-t-10 mg-md-t-0" name="cudate" readonly value="{{ $cuDate }}" placeholder="Date">
            <a href="{{ route('product') }}" class="btn btn-info pd-y-13 pd-x-20 bd-0 mg-md-l-10 mg-t-10 mg-md-t-0">Add Product</a>
          </div>
        </div><!-- d-flex -->

        <div class="d-flex align-items-center justify-content- bg-dark-100 ht-md-160 bd pd-x-20 mg-t-10" style="background-color: #72b8f1">
          <div class="d-md-flex pd-y-20 pd-md-y-0">
            <div class="form-layout pd-t-10">
              <div class="row mg-b-25">
                <div class="col-lg-4">
                  <div class="form-group">
                    <select class="select2-show-search form-control mg-md-l-10 mg-t-10 mg-md-t-0" id="pro_id" name="pro_id" required data-placeholder="Choose products">
                      <option label="Choose one"></option>
                      @foreach ($product as $row)
                        <option value="{{ $row->id }}">{{ $row->pro_name }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <input class="form-control" type="number" name="pprice" id="pprice" required value="" placeholder="Purchase price">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group">
                    <input class="form-control" type="number" id="sprice" name="sprice" required value="" placeholder="Sales price">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group mg-b-10-force">
                    <label class="form-control-label">Quantity: <span class="tx-danger">*</span></label>
                    <input class="form-control" type="number" onkeyup="salespriceBig()" name="qty" id="qty" required placeholder="Enter quantity">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group mg-b-10-force">
                    <label class="form-control-label">Expire Date: <span class="tx-danger">*</span></label>
                    <input class="form-control" type="date" name="exdate" id="exdate" required placeholder="expire date">
                  </div>
                </div>
                <div class="col-lg-4">
                  <div class="form-group mg-b-10-force">
                    <button class="btn btn-info pd-y-13 pd-x-20 bd-0 mg-md-l-10 mg-t-10 mg-md-t-0" type="submit">Save</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div><!-- d-flex -->
      </form>

      <div class="table-responsive mt-2">
        <table class="table table-hover table-bordered mt-2">
          <thead>
            <tr>
              <th scope="col" colspan="1">Item</th>
              <th scope="col">Qty</th>
              <th scope="col">Price</th>
              <th scope="col">Sub total</th>
            </tr>
          </thead>
          <tbody id="datahel"></tbody>
        </table>
      </div>

      <div class="d-flex align-items-center justify-content-center bg-gray-180 ht-md-160 bd pd-x-20" style="background-color: #a3c9e9">
        @if ($errors->any())
        <div class="alert alert-danger">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
        @endif

        <form action="{{ url('/purchase_account') }}" method="post">
          @csrf
          <div class="d-md-flex pd-y-20 pd-md-y-0">
            <div class="form-layout pd-t-10">
              <div class="row mg-b-25">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label class="form-control-label">Subtotal: <span class="tx-danger">*</span></label>
                    <input class="form-control" type="number" readonly id="subtotal" name="subtotal" value="" placeholder="subtotal">
                    <input class="form-control" type="hidden" id="vno" name="voucher_no">
                    <input class="form-control" type="hidden" id="sno" name="sno">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label class="form-control-label">Discount: <span class="tx-danger">*</span></label>
                    <input class="form-control" type="number" name="discount" id="discount" onkeyup="mydiscount()" value="" placeholder="discount">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group mg-b-10-force">
                    <label class="form-control-label">Old amount: <span class="tx-danger">*</span></label>
                    <input class="form-control" type="number" readonly name="oldamount" id="oldamount" value="0" placeholder="old amount">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group mg-b-10-force">
                    <label class="form-control-label">Total amount: <span class="tx-danger">*</span></label>
                    <input class="form-control" type="number" name="total" readonly id="total" value="" placeholder="Total amount">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group mg-b-10-force">
                    <label class="form-control-label">Paid amount: <span class="tx-danger">*</span></label>
                    <input class="form-control" type="number" name="paid" id="paid" onkeyup="duecheck()" value="" placeholder="paid amount">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group mg-b-10-force">
                    <label class="form-control-label">Total Due: <span class="tx-danger">*</span></label>
                    <input class="form-control" type="number" readonly name="due" id="due" value="" placeholder="total due">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label class="form-control-label">Payment Method:</label>
                    <select name="rdio" class="form-control" required id="payment">
                      <option value="cash">Cash</option>
                      <option value="bank">Bank</option>
                      <option value="bkash">Bkash</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <input class="form-control" type="hidden" name="bacc" id="bacc">
                    <select name="acc" id="acc" class="form-control">
                      <option value="">choose one..</option>
                      @foreach ($bank as $rr)
                        <option value="{{ $rr->id.'\\'.$rr->ac_number }}">{{ $rr->bank_name }}</option>
                      @endforeach
                    </select>
                    <input class="form-control" type="text" name="acc_name" id="acc_name">
                    <input class="form-control" type="number" name="acc_num" id="acc_num">
                    <input class="form-control" type="text" readonly name="" id="numberbank">
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group mg-b-10-force">
                    <button class="btn btn-info pd-y-13 pd-x-20 bd-0 mg-md-l-10 mg-md-t-0" id="two" type="submit">Submit</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

</div>
@endsection

@push('script')
<script>
$('#sup_id').on('change', function() {
  var res = this.value;
  getoldamount(res);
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

function salespriceBig() {
  var a = document.getElementById('pprice').value;
  var b = document.getElementById('sprice').value;
  if (a >= b) {
    alert("Sorry!Sales price always greater than purchase price");
    document.getElementById('sprice').value = " ";
    document.getElementById('sprice').focus();
  }
}

$('#two').click(function() {
  var aa = document.getElementById('ver_input').value;
  $('#vno').val(aa);
  $('#sno').val(document.getElementById('sup_id').value);
});

function mydiscount() {
  document.getElementById('total').value = parseInt(document.getElementById('subtotal').value) + parseInt(document.getElementById('oldamount').value) - parseInt(document.getElementById('discount').value);
}

function duecheck() {
  document.getElementById('due').value = parseInt(document.getElementById('total').value) - parseInt(document.getElementById('paid').value);
}

$(function() {
  function fetchData() {
    var mm = document.getElementById('ver_input').value;
    var url = '{{ url('purch') }}';
    $.ajax({
      type: "GET",
      url: url,
      data: { id: mm },
      dataType: "json",
      success: function(response) {
        var sum = 0;
        $("#datahel").html(" ");
        $.each(response.pur, function(key, item) {
          $("#datahel").append('<tr><td><strong class="book-title">' + item.pro_name + '</strong></td><td class="item-stock">' + item.quant + '</td><td class="item-qty">৳' + item.pu_price + '</td><td class="item-price">৳ ' + parseInt(item.quant) * parseInt(item.pu_price) + '</td> </tr>');
          sum = sum + parseInt(item.quant) * parseInt(item.pu_price);
        });
        document.getElementById('subtotal').value = sum;
      }
    });
  }

  toastr.options = { "closeButton": true, "newestOnTop": true, "positionClass": "toast-top-right" };
  $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });

  $('#contactform').submit(function(e) {
    e.preventDefault();
    var data = $(this).serialize();
    var url = '{{ url('purchase_add') }}';
    $.ajax({
      url: url,
      method: 'POST',
      data: data,
      success: function(response) {
        if (response.success) {
          toastr.success(response.success);
          document.getElementById('pprice').value = '';
          document.getElementById('sprice').value = '';
          document.getElementById('qty').value = '';
          document.getElementById('exdate').value = '';
          document.getElementById('pro_id').selectedIndex = 0;
          fetchData();
        }
      },
      error: function(error) { console.log(error); }
    });
  });
});

$(function() {
  'use strict';
  $('.select2').select2({ minimumResultsForSearch: Infinity });
  $('.select2-show-search').select2({ minimumResultsForSearch: '' });
  $('.select2-tag').select2({ tags: true, tokenSeparators: [',', ' '] });
});

var x = document.getElementById("acc");
var y = document.getElementById("acc_num");
var z = document.getElementById("acc_name");
var numberbank = document.getElementById("numberbank");
numberbank.style.display = "none";
x.style.display = "none";
y.style.display = "none";
z.style.display = "none";

$('#payment').on('change', function() {
  var res = this.value;
  if (res == 'cash') {
    z.style.display = "none"; x.style.display = "none"; numberbank.style.display = "none"; y.style.display = "none";
  }
  if (res == 'bkash') {
    document.getElementById("acc_num").value = "";
    x.style.display = "none"; z.style.display = "block"; numberbank.style.display = "none"; y.style.display = "block";
    document.getElementById('acc_name').placeholder = "bkash user name";
    document.getElementById('acc_num').placeholder = "bkash number";
  }
  if (res == 'bank') {
    numberbank.style.display = "block"; z.style.display = "none"; x.style.display = "block"; y.style.display = "block";
    document.getElementById('acc_num').placeholder = "cheque number";
  }
});

$('#acc').on('change', function() {
  var res = this.value.split("\\");
  document.getElementById("bacc").value = res[0];
  document.getElementById("numberbank").value = "A/C Number --" + res[1];
});
</script>
@endpush
