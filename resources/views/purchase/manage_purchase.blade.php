@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-shopping-bag"></i> Manage Purchase</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Manage Purchase</span>
      </div>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-list"></i> Purchase History</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="example" class="table display responsive nowrap">
          <thead>
            <tr>
              <th>Date</th>
              <th>Bill</th>
              <th>Chalan</th>
              <th>Supplier</th>
              <th>Event</th>
              <th>Sub total</th>
              <th>Discount</th>
              <th>Total (with old due)</th>
              <th>Paid</th>
              <th>Due</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- View Modal --}}
  <div id="modaldemo3" class="modal fade">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content tx-size-sm">
        <div class="modal-header pd-x-20">
          <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Purchase Product List</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body pd-20">
          <div class="table-responsive">
            <table class="table table-hover table-bordered table-primary mg-b-0">
              <thead>
                <tr>
                  <th scope="col" colspan="1">Item name</th>
                  <th scope="col">Quantity</th>
                  <th scope="col">Price</th>
                  <th scope="col">Sub total</th>
                </tr>
              </thead>
              <tbody id="datahel"></tbody>
              <tfoot id="tfoothel"></tfoot>
            </table>
          </div>
        </div><!-- modal-body -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary pd-x-20" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div><!-- modal-dialog -->
  </div><!-- modal -->

</div>
@endsection
@push('script')
<script>
function viewpurchase(id) { fetchData(id); }

loadData();
function loadData() {
  $('#example').DataTable({
    processing: true,
    serverSide: true,
    ajax: { url: '{{ route('purchasehistory') }}' },
    columns: [
      { data: 'date', name: 'date' },
      { data: 'voucher_no', name: 'voucher_no' },
      { data: 'chalan', name: 'chalan' },
      { data: 'sup_name', name: 'sup_name' },
      { data: 'event', name: 'event' },
      { data: 'subtotal', name: 'subtotal' },
      { data: 'discount', name: 'discount' },
      { data: 'total', name: 'total' },
      { data: 'paid', name: 'paid' },
      { data: 'due', name: 'due' },
      { data: 'action', name: 'action', orderable: false, searchable: false },
    ],
    dom: 'Bfrtip',
    buttons: [
      'copy', 'csv', 'excel', 'pdf',
      {
        extend: 'print', footer: true,
        exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10] },
        message: "<center><h1>Purchase History</h1></center><br>" + new Date(),
        customize: function(win) { $(win.document.body).css('font-size', '10pt').prepend('<img src="{{ asset('assets/img/logo3.png') }}" style="position:absolute; opacity: 0.2;  top:0; left:0;" />'); $(win.document.body).find('table').addClass('compact').css('font-size', 'inherit'); }
      }
    ],
  });
}

function fetchData(id) {
  var mm = id;
  var url = '{{ url('purch') }}';
  $.ajax({
    type: "GET",
    url: url,
    data: { id: mm },
    dataType: "json",
    success: function(response) {
      var sum = 0;
      $("#datahel").html(" ");
      $('#tfoothel').html(" ");
      $.each(response.pur, function(key, item) {
        $('#datahel').append('<tr><td><strong class="book-title">' + item.pro_name + '</strong></td><td class="item-stock">' + item.quant + '</td><td class="item-qty">৳' + item.pu_price + '</td><td class="item-price">৳ ' + parseInt(item.quant) * parseInt(item.pu_price) + '</td> </tr>');
        sum = sum + parseInt(item.quant) * parseInt(item.pu_price);
      });
      $('#tfoothel').append('<tr class="text-offset"> <td colspan="3">Total</td><td>' + sum + '</td></tr>');
    }
  });
}

$(document).on('click', '.delete', function() {
  alert("Are you sure to delete this invoice!");
  user_id = $(this).attr('id');
  res = user_id.split('//');
  id = res[0];
  event = res[1];
  sup = res[2];
  var url = '{{ url('deletepurchasebill') }}';
  $.ajax({
    type: "GET",
    url: url,
    data: { id: id, event: event, sup: sup },
    dataType: "json",
    success: function(response) {
      if (response.success) {
        toastr.success(response.success);
        $('#example').DataTable().destroy();
        loadData();
      } else {
        toastr.error(response.error);
      }
    }
  });
});
</script>
@endpush
