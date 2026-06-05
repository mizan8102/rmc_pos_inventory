@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-undo"></i> Purchase Return</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Purchase Return</span>
      </div>
    </div>
  </div>

  {{-- Info Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-info-circle"></i> Select Purchase Bill</h6>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Supplier <span class="tx-danger">*</span></label>
          <select class="select2-show-search form-control" name="sup_id" id="sup_id" required data-placeholder="Choose supplier">
            <option value="">Choose supplier</option>
            @foreach ($sup as $row)
              <option value="{{ $row->id }}">{{ $row->sup_name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Bill No <span class="tx-danger">*</span></label>
          <select class="select2-show-search form-control" name="bill_no" id="bill_no" required data-placeholder="Choose bill">
            <option value="">Choose Bill</option>
          </select>
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Bill Date</label>
          <input class="form-control" type="text" readonly name="billdate" id="billdate" placeholder="Bill date">
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Previous Subtotal</label>
          <input class="form-control" type="text" name="subtotal" readonly id="subtotal" placeholder="—">
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Previous Discount</label>
          <input class="form-control" type="text" readonly name="pdiscount" id="pdiscount" placeholder="—">
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Previous Total</label>
          <input class="form-control" type="text" readonly name="ptotal" id="ptotal" placeholder="—">
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Paid</label>
          <input class="form-control" type="text" readonly name="ppaid" id="ppaid" placeholder="—">
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Due</label>
          <input class="form-control" type="text" readonly name="pdue" id="pdue" placeholder="—">
        </div>
      </div>
    </div>
  </div>

  {{-- Items Table --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-list"></i> Purchase Items</h6>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-bordered mb-0">
          <thead>
            <tr>
              <th>Item Name</th>
              <th>Quantity</th>
              <th>Price</th>
              <th>Sub Total</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="datahel"></tbody>
          <tfoot id="tfoothel"></tfoot>
        </table>
      </div>
    </div>
  </div>

</div>

{{-- Return Modal --}}
<div class="modal fade" id="modaldemo3" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title"><i class="fa fa-undo me-1"></i> Return Item</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-control-label">Previous Quantity</label>
          <input class="form-control" type="text" id="pqtyv" readonly placeholder="">
          <input class="form-control" type="hidden" id="pid" readonly>
          <input class="form-control" type="hidden" id="pur_price" readonly>
        </div>
        <div class="mb-3">
          <label class="form-control-label">Previous Sub Total</label>
          <input class="form-control" type="text" id="psubtotal" readonly placeholder="">
        </div>
        <div class="mb-3">
          <label class="form-control-label">Return Quantity <span class="tx-danger">*</span></label>
          <input class="form-control" type="text" id="returnqty" onkeyup="view()" placeholder="Enter return qty">
        </div>
        <div class="mb-3">
          <label class="form-control-label">Return Amount</label>
          <input class="form-control" type="text" readonly id="reamount" placeholder="">
        </div>
        <div class="d-grid">
          <button class="btn btn-danger return" id="return">
            <i class="fa fa-undo me-1"></i> Confirm Return
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('script')
<script>
function view(){
  var rqty = document.getElementById("returnqty").value;
  var pur_price = document.getElementById("pur_price").value;
  document.getElementById("reamount").value = parseInt(rqty) * parseInt(pur_price);
}

function fetchData(id) {
  $.getJSON('{{ url("billfetch") }}', { id: id }, function(response) {
    $('#bill_no').html('<option>Choose one...</option>');
    $.each(response.data, function(k, item) {
      $("#bill_no").append('<option value="' + item.voucher_no + '">' + item.voucher_no + '</option>');
    });
  });
}

function billdata(id) {
  $.getJSON('{{ url("billdata") }}', { id: id }, function(response) {
    var sum = 0;
    $("#datahel").html("");
    $('#tfoothel').html("");
    ['billdate','subtotal','pdiscount','ptotal','ppaid','pdue'].forEach(function(f){ document.getElementById(f).value = 0; });
    $.each(response.pur, function(k, item) {
      var st = parseInt(item.quant) * parseInt(item.pu_price);
      $('#datahel').append('<tr><td><strong>' + item.pro_name + '</strong></td><td>' + item.quant + '</td><td>৳' + item.pu_price + '</td><td>৳' + st + '</td><td><button class="btn btn-sm btn-danger" id="myBtn" data-bs-toggle="modal" data-bs-target="#modaldemo3" value="' + item.pid + '/' + item.pu_price + '/' + item.quant + '/">Return</button></td></tr>');
      sum += st;
    });
    $('#tfoothel').append('<tr><td colspan="3"><strong>Total</strong></td><td><strong>৳' + sum + '</strong></td><td></td></tr>');
    document.getElementById("billdate").value  = response.billdata.date;
    document.getElementById("subtotal").value  = response.billdata.subtotal;
    document.getElementById("pdiscount").value = response.billdata.discount;
    document.getElementById("ptotal").value    = response.billdata.total;
    document.getElementById("ppaid").value     = response.billdata.paid;
    document.getElementById("pdue").value      = response.billdata.due;
  });
}

$(function(){
  $('.select2-show-search').select2({ minimumResultsForSearch: '' });
  $('#sup_id').on('change', function(){ fetchData(this.value); });
  $('#bill_no').on('change', function(){ billdata(this.value); });

  $(document).on("click","#myBtn",function(){
    var res = this.value.split("/");
    document.getElementById("pid").value      = res[0];
    document.getElementById("pur_price").value = res[1];
    document.getElementById("pqtyv").value     = res[2];
    document.getElementById("psubtotal").value = parseInt(res[1]) * parseInt(res[2]);
  });

  $(document).on("click","#return",function(){
    var sup  = $('#sup_id').val(), bill = $('#bill_no').val();
    var pid  = $('#pid').val(), rqty = $('#returnqty').val();
    var pur  = parseInt($('#pur_price').val()), pqsub = parseInt(rqty) * pur;
    var ssq  = parseInt($('#pqtyv').val());
    var ptotal = parseInt($('#ptotal').val()), ppaid = parseInt($('#ppaid').val());
    var subtotal = parseInt($('#subtotal').val());
    $.getJSON('{{ url("returnbilladd") }}', {
      sup: sup, bill: bill, pid: pid,
      stotal: ptotal - pqsub, sbt: subtotal - pqsub,
      fquant: ssq - parseInt(rqty), rpaid: ppaid - pqsub
    }, function(res){
      if(res.success){ toastr.success(res.success); $('#modaldemo3').modal('hide'); }
      else toastr.error(res.error);
    });
  });
});
</script>
@endpush
