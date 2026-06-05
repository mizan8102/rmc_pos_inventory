@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-shopping-cart"></i> Sales History</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Sales History</span>
      </div>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-list"></i> Sales History</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="example" class="table display responsive nowrap">
          <thead>
            <tr>
              <th>Date</th>
              <th>Bill</th>
              <th>Customer</th>
              <th>Phone</th>
              <th>Qty</th>
              <th>Total Liter</th>
              <th>Event</th>
              <th>Sub total</th>
              <th>Discount</th>
              <th>Total</th>
              <th>Paid</th>
              <th>Due</th>
              <th>#</th>
              <th>Creator</th>
            </tr>
          </thead>
          <tbody></tbody>
          <tfoot>
            <tr>
              <th></th><th></th><th></th><th></th><th></th><th></th>
              <th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>

  <div id="confirmModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-danger">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <h2 class="modal-title text-white">Confirmation</h2>
        </div>
        <div class="modal-body">
          <h4 align="center" style="margin:0; color: black;">Are you sure you want to remove this data?</h4>
        </div>
        <div class="modal-footer">
          <button type="button" name="ok_button" id="ok_button" class="btn btn-danger">OK</button>
          <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
@push('script')
<script>
loadData();
function loadData() {
  $('#example').DataTable({
    paging: false,
    serverSide: true,
    processing: true,
    scroller: true,
    scrollY: 450,
    ajax: { url: '{{ route('saleshistorshow') }}' },
    columns: [
      { data: 'date', name: 'date' },
      { data: 'bill_no', name: 'bill_no' },
      { data: 'name', name: 'name' },
      { data: 'phone', name: 'phone' },
      { data: 'totalPro', name: 'totalPro' },
      { data: 'totalLiter', name: 'totalLiter' },
      { data: 'event', name: 'event' },
      { data: 'subtotal', name: 'subtotal' },
      { data: 'discount', name: 'discount' },
      { data: 'total', name: 'total' },
      { data: 'paid', name: 'paid' },
      { data: 'due', name: 'due' },
      { data: 'action', name: 'action', orderable: false, searchable: false },
      { data: 'creator_role', name: 'creator_role' },
    ],
    dom: 'Bfrtip',
    buttons: [
      'copy', 'csv', 'excel', 'pdf',
      {
        extend: 'print', footer: true,
        exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11] },
        message: "<center><h1>Invoice History</h1></center><br>" + new Date(),
        customize: function(win) { $(win.document.body).css('font-size', '10pt').prepend('<img src="{{ asset('assets/img/logo3.png') }}" style="position:absolute; opacity: 0.2;  top:0; left:0;" />'); $(win.document.body).find('table').addClass('compact').css('font-size', 'inherit'); }
      }
    ],
    footerCallback: function(row, data, start, end, display) {
      var api = this.api();
      var intVal = function(i) { return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0; };
      total = api.column(10, { page: 'current' }).data().reduce(function(a, b) { return intVal(a) + intVal(b); }, 0);
      pageTotal = api.column(9, { page: 'current' }).data().reduce(function(a, b) { return intVal(a) + intVal(b); }, 0);
      totaLiter = api.column(5, { page: 'current' }).data().reduce(function(a, b) { return intVal(a) + intVal(b); }, 0);
      $(api.column(9).footer()).html('৳' + pageTotal);
      $(api.column(10).footer()).html('৳' + total);
      $(api.column(5).footer()).html(totaLiter + " L");
    },
  });
}

var id;
var event;

$(document).on('click', '.edit', function() {
  var invoice = $(this).attr('id');
  let url = "{{URL::to('print/:id')}}";
  url = url.replace(':id', invoice);
  window.location.href = url;
});

$(document).on('click', '.delete', function() {
  confirm("Are you sure to delete this invoice!");
  user_id = $(this).attr('id');
  res = user_id.split('//');
  id = res[0];
  event = res[1];
  cus = res[2];
  var url = '{{ url('deletesalesbill') }}';
  $.ajax({
    type: "GET",
    url: url,
    data: { id: id, event: event, cus: cus },
    dataType: "json",
    success: function(response) {
      if (response.success) { toastr.success(response.success); $('#example').DataTable().destroy(); loadData(); }
      else { toastr.error(response.error); }
    }
  });
});

$('#ok_button').click(function() {
  $.ajax({
    url: "sample/destroy/" + user_id,
    beforeSend: function() { $('#ok_button').text('Deleting...'); },
    success: function(data) {
      setTimeout(function() { $('#confirmModal').modal('hide'); $('#user_table').DataTable().ajax.reload(); alert('Data Deleted'); }, 2000);
    }
  });
});
</script>
@endpush
