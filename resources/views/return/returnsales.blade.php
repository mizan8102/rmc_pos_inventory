@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-undo"></i> Sales Return</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Sales Return</span>
      </div>
    </div>
  </div>

  {{-- Info Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-info-circle"></i> Select Sales Bill</h6>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Customer <span class="tx-danger">*</span></label>
          <select class="select2-show-search form-control" name="sup_id" id="sup_id" required data-placeholder="Choose customer">
            <option value="">Choose customer</option>
            @foreach ($cus as $row)
              <option value="{{ $row->id }}">{{ $row->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Bill No <span class="tx-danger">*</span></label>
          <select class="select2-show-search form-control" name="bill_no" id="bill_no" required data-placeholder="Choose bill">
            <option value="">Choose one...</option>
          </select>
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Bill Date</label>
          <input class="form-control" type="text" readonly name="billdate" id="billdate" placeholder="—">
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Previous Subtotal</label>
          <input class="form-control" type="text" readonly id="subtotal" placeholder="—">
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Previous Discount</label>
          <input class="form-control" type="text" readonly id="pdiscount" placeholder="—">
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Previous Total</label>
          <input class="form-control" type="text" readonly id="ptotal" placeholder="—">
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Paid</label>
          <input class="form-control" type="text" readonly id="ppaid" placeholder="—">
        </div>
        <div class="col-lg-3 col-md-6">
          <label class="form-control-label">Due</label>
          <input class="form-control" type="text" readonly id="pdue" placeholder="—">
        </div>
      </div>
    </div>
  </div>

  {{-- Items Table --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-list"></i> Sales Items</h6>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-bordered mb-0">
          <thead>
            <tr>
              <th>Item Name</th><th>Quantity</th><th>Price</th><th>Sub Total</th><th>Action</th>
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
<div class="modal fade" id="modalLoginAvatar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title"><i class="fa fa-undo me-1"></i> Return Item</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-control-label">Previous Quantity</label>
          <input class="form-control" type="text" id="pqtyv" readonly>
          <input class="form-control" type="hidden" id="pid" readonly>
          <input class="form-control" type="hidden" id="pur_price" readonly>
        </div>
        <div class="mb-3">
          <label class="form-control-label">Previous Sub Total</label>
          <input class="form-control" type="text" id="psubtotal" readonly>
        </div>
        <div class="mb-3">
          <label class="form-control-label">Return Quantity <span class="tx-danger">*</span></label>
          <input class="form-control" type="text" id="returnqty" onkeyup="view()" placeholder="Enter qty">
        </div>
        <div class="mb-3">
          <label class="form-control-label">Return Amount</label>
          <input class="form-control" type="text" readonly id="reamount">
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
  var price = document.getElementById("pur_price").value;
  document.getElementById("reamount").value = parseInt(rqty) * parseInt(price);
}

function fetchData(id) {
  $.getJSON('{{ url("salesbillfetch") }}', { id: id }, function(res) {
    $('#bill_no').html('<option>Choose one...</option>');
    $.each(res.data, function(k, item) {
      $("#bill_no").append('<option value="' + item.bill_no + '">' + item.bill_no + '</option>');
    });
  });
}

function billdata(id) {
  $.getJSON('{{ url("salesbilldata") }}', { id: id }, function(res) {
    var sum = 0;
    $("#datahel").html(""); $('#tfoothel').html("");
    ['billdate','subtotal','pdiscount','ptotal','ppaid','pdue'].forEach(function(f){ document.getElementById(f).value = 0; });
    $.each(res.pur, function(k, item) {
      var st = parseInt(item.quantity) * parseInt(item.price);
      $('#datahel').append('<tr><td><strong>' + item.pro_name + '</strong></td><td>' + item.quantity + '</td><td>৳' + item.price + '</td><td>৳' + st + '</td><td><button class="btn btn-sm btn-danger" id="myBtn" data-bs-toggle="modal" data-bs-target="#modalLoginAvatar" value="' + item.pid + '/' + item.price + '/' + item.quantity + '/">Return</button></td></tr>');
      sum += st;
    });
    $('#tfoothel').append('<tr><td colspan="3"><strong>Total</strong></td><td><strong>৳' + sum + '</strong></td><td></td></tr>');
    document.getElementById("billdate").value  = res.billdata.date;
    document.getElementById("subtotal").value  = res.billdata.subtotal;
    document.getElementById("pdiscount").value = res.billdata.discount;
    document.getElementById("ptotal").value    = res.billdata.total;
    document.getElementById("ppaid").value     = res.billdata.paid;
    document.getElementById("pdue").value      = res.billdata.due;
  });
}

$(function(){
  $('.select2-show-search').select2({ minimumResultsForSearch: '' });
  $('#sup_id').on('change', function(){ fetchData(this.value); });
  $('#bill_no').on('change', function(){ billdata(this.value); });

  $(document).on("click","#myBtn",function(){
    var res = this.value.split("/");
    document.getElementById("pid").value       = res[0];
    document.getElementById("pur_price").value = res[1];
    document.getElementById("pqtyv").value     = res[2];
    document.getElementById("psubtotal").value = parseInt(res[1]) * parseInt(res[2]);
  });

  $(document).on("click","#return",function(){
    var sup = $('#sup_id').val(), bill = $('#bill_no').val();
    var pid = $('#pid').val(), rqty = parseInt($('#returnqty').val());
    var price = parseInt($('#pur_price').val()), pqsub = rqty * price;
    var ssq   = parseInt($('#pqtyv').val());
    var ptotal = parseInt($('#ptotal').val()), ppaid = parseInt($('#ppaid').val());
    var subtotal = parseInt($('#subtotal').val());
    var psc = parseInt($('#psubtotal').val()) - parseInt($('#reamount').val());
    $.getJSON('{{ url("returnsalesbilladd") }}', {
      sup: sup, bill: bill, pid: pid,
      stotal: ptotal - pqsub, sbt: subtotal - pqsub,
      fquant: ssq - rqty, rpaid: ppaid - pqsub, psc: psc
    }, function(res){
      if(res.success){ toastr.success(res.success); $('#modalLoginAvatar').modal('hide'); }
      else toastr.error(res.error);
    });
  });
});
</script>
@endpush
